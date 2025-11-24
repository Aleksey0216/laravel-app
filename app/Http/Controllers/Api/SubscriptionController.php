<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Services\SubscriptionService;
use Exception;

class SubscriptionController extends Controller
{
    protected $service;

    public function __construct(SubscriptionService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = $request->only('status', 'user_id');
        $sort = $request->query('sort', 'id');
        $order = $request->query('order', 'asc');
        $perPage = $request->query('per_page', 5);

        $subscriptions = $this->service->getFiltered($filters, $sort, $order, $perPage);
        return response()->json($subscriptions);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan' => 'required|string|max:255',
            'expires_at' => 'required|date',
        ]);

        $subscription = $this->service->create(
            $data['user_id'],
            $data['plan'],
            $data['expires_at']
        );

        return response()->json($subscription, 201);
    }

    public function show(Subscription $subscription)
    {
        return response()->json($subscription->load('user'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $data = $request->validate([
            'plan' => 'sometimes|string|max:255',
            'status' => 'sometimes|in:active,canceled,expired',
            'expires_at' => 'sometimes|date',
        ]);

        $subscription->update($data);
        return response()->json($subscription);
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        return response()->json(null, 204);
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan' => 'required|string|max:255',
            'expires_at' => 'required|date',
        ]);

        try {
            $subscription = $this->service->create(
                $data['user_id'],
                $data['plan'],
                $data['expires_at']
            );

            return response()->json([
                'message' => 'Subscription successfully created',
                'subscription' => $subscription,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create subscription',
                'error' => $e->getMessage(),
            ]);
        }
    }
}
