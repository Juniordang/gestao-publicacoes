<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePublicationRequest;
use App\Http\Requests\UpdatePublicationRequest;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicationController extends Controller
{

    public function index(Request $request)
    {
        $publications = Publication::with('user')
            ->where('user_id', $request->user()->id)
            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', "%{$request->search}%")
                        ->orWhere('content', 'like', "%{$request->search}%");
                });
            })
            ->when($request->status, function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->social_network, function ($query) use ($request) {
                $query->where('social_network', $request->social_network);
            })
            ->when($request->start_date, function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->start_date);
            })
            ->when($request->end_date, function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->end_date);
            })
            ->latest()
            ->paginate($request->input('per_page', 10));

        return response()->json($publications);
    }


    public function store(StorePublicationRequest $request)
    {
        $validatedData = $request->validated();

        $validatedData['user_id'] = $request->user()->id;

        $publication = Publication::create($validatedData);

        Cache::forget("dashboard_stats_{$request->user()->id}");
        // dd($publication);

        return response()->json($publication, 201);
    }


    public function show(Publication $publication)
    {
        $publication->load('user');

        return response()->json($publication);
    }

    public function update(UpdatePublicationRequest $request, Publication $publication)
    {

        if ($publication->status === 'canceled') {
            return response()->json([
                'message' => 'Não foi possível realizar esta ação.',
                'errors' => [
                    'status' => ['Esta publicação já foi cancelada e não pode ser editada.']
                ]
            ], 422);
        }

        $validatedData = $request->validated();

        $publication->update($validatedData);

        Cache::forget("dashboard_stats_{$publication->user_id}");


        return response()->json($publication, 200);
    }

    public function destroy(Publication $publication)
    {
        $publication->delete();

        Cache::forget("dashboard_stats_{$publication->user_id}");

        return response()->noContent();
    }
}
