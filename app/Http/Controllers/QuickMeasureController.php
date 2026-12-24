<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\MeasurementSheet;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuickMeasureController extends Controller
{
    public function __construct(private OrderService $orders)
    {
    }

    public function create(): View
    {
        return view('quick-measure.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            // Client
            'client_id' => ['nullable', 'integer', 'exists:clients,id'],
            'client_name' => ['required_without:client_id', 'nullable', 'string', 'max:255'],
            'client_phone' => ['required_without:client_id', 'nullable', 'string', 'max:30'],

            // Articles + mesures
            'articles' => ['nullable', 'array'],
            'articles.*.description' => ['required_with:articles', 'string', 'max:255'],
            'articles.*.quantity' => ['required_with:articles', 'integer', 'min:1'],
            'articles.*.unit_price' => ['required_with:articles', 'numeric', 'min:0'],
            'articles.*.sheet_name' => ['nullable', 'string', 'max:255'],
            'articles.*.image_path' => ['nullable', 'string', 'max:255'],
            'articles.*.measures' => ['nullable', 'array'],
            'articles.*.measures.*.label' => ['required_with:articles.*.measures', 'string', 'max:255'],
            'articles.*.measures.*.value' => ['required_with:articles.*.measures', 'string', 'max:50'],
            'articles.*.measures.*.unit' => ['required_with:articles.*.measures', 'in:cm,inch,m'],

            // Action
            'action' => ['required', 'in:order,client_only'],
        ]);

        $userId = $request->user()->id;

        // 1. Résoudre ou créer le client
        if (! empty($data['client_id'])) {
            $client = Client::forUser($userId)->findOrFail($data['client_id']);
        } else {
            $client = Client::create([
                'user_id' => $userId,
                'name' => $data['client_name'],
                'phone' => $data['client_phone'],
            ]);
        }

        // 2. Créer les fiches de mesures + articles (dans une transaction)
        $articles = $data['articles'] ?? [];

        DB::transaction(function () use ($client, $articles, $data) {
            foreach ($articles as $index => $article) {
                // Créer la fiche de mesures si un nom est fourni
                $sheet = null;
                if (! empty($article['sheet_name'])) {
                    // Image 
                    if ($request->hasFile('image_path')) {
                        $article['image_path'] = $request->file('image_path')
                            ->store("measurement-sheets/{$client->id}", 'public');
                    }
                    unset($article['image_path']);

                    $sheet = $client->measurementSheets()->create([
                        'name' => $article['sheet_name'],
                        'image_path' => $article['image_path'],
                    ]);

                    foreach ($article['measures'] ?? [] as $pos => $measure) {
                        $sheet->items()->create([
                            'label' => $measure['label'],
                            'value' => $measure['value'],
                            'unit' => $measure['unit'],
                            'position' => $pos,
                        ]);
                    }
                }

                // Créer la commande si demandé
                if ($data['action'] === 'order') {
                    // On regroupe les articles dans une seule commande plus bas
                }
            }
        });

        // 3. Si "commande", créer la commande avec tous les articles
        if ($data['action'] === 'order' && ! empty($articles)) {
            $orderItems = [];

            foreach ($articles as $article) {
                // Retrouver la fiche créée pour cet article (par nom + client)
                $sheet = null;
                if (! empty($article['sheet_name'])) {
                    $sheet = $client->measurementSheets()
                        ->where('name', $article['sheet_name'])
                        ->latest('id')
                        ->first();
                }

                $orderItems[] = [
                    'description' => $article['description'],
                    'measurement_sheet_id' => $sheet?->id,
                    'quantity' => $article['quantity'],
                    'unit_price' => $article['unit_price'],
                ];
            }

            $this->orders->create($client, [
                'type' => 'sur_mesure',
                'delivery_date' => null,
                'notes' => null,
                'items' => $orderItems,
            ]);
        }

        return redirect()->route('clients.show', $client)
            ->with('success', $data['action'] === 'order'
                ? 'Client, mesures et commande créés.'
                : 'Client et mesures enregistrés.');
    }
}