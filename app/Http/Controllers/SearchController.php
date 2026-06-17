<?php
namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(protected SearchService $searchService) {}

    public function search(Request $request): JsonResponse
    {
        $request->validate(['q' => 'required|string|min:2|max:100']);

        $query = $request->get('q');

        return response()->json([
            'users' => $this->searchService->searchUsers($query),
            'clans' => $this->searchService->searchClans($query),
        ]);
    }
}