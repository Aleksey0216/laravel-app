<?php

namespace App\Services;

use App\Models\Subscription;
use Illuminate\Support\Carbon;

class SubscriptionService
{
    public function getAllSubscriptions()
    {
        return Subscription::all();
    }

    public function getActive()
    {
        return Subscription::where('status', 'active')
            ->orderBy('expires_at', 'asc')
            ->get();
    }

    public function create(int $userId, string $plan, string $expiresAt)
    {
        return Subscription::create([
            'user_id' => $userId,
            'plan' => $plan,
            'status' => 'active',
            'expires_at' => $expiresAt,
        ]);
    }

    public function isExpired(Subscription $subscription): bool
    {
        return Carbon::parse($subscription->expires_at)->isPast();
    }

    public function cancel(Subscription $subscription)
    {
        $subscription->status = 'canceled';
        $subscription->save();

        return $subscription;
    }

    public function filter(array $filters)
    {
        $query = Subscription::query();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['expires_before'])) {
            $query->whereDate('expires_at', '<=', $filters['expires_before']);
        }

        if (!empty($filters['expires_after'])) {
            $query->whereDate('expires_at', '>=', $filters['expires_after']);
        }

        return $query->get();
    }

    public function getFiltered(array $filters = [], string $sort = 'id', string $order = 'asc', int $perPage = 5)
    {
        $query = Subscription::query();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query->orderBy($sort, $order)->paginate($perPage);
    }

    public function getPaginate(int $perPage = 10)
    {
        return Subscription::paginate($perPage);
    }
}
