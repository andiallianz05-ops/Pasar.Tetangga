<?php

namespace App\Livewire\Concerns;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

trait InteractsWithFavorites
{
    /**
     * Get unique session identifier for guest users.
     */
    protected function getSessionIdentifier(): string
    {
        if (! Session::has('guest_favorite_session_id')) {
            Session::put('guest_favorite_session_id', Session::getId() . '_' . bin2hex(random_bytes(8)));
        }

        return Session::get('guest_favorite_session_id');
    }

    /**
     * Check if a product is favorited by current user or guest session.
     */
    public function isFavorited(int $productId): bool
    {
        if (Auth::check()) {
            return Favorite::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->exists();
        }

        $sessionId = $this->getSessionIdentifier();
        return Favorite::where('session_id', $sessionId)
            ->where('product_id', $productId)
            ->exists();
    }

    /**
     * Toggle favorite status.
     */
    public function toggleFavorite(int $productId)
    {
        $product = Product::published()->findOrFail($productId);

        if (Auth::check()) {
            $existing = Favorite::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                $existing->delete();
                $this->dispatch('favorite-updated', productId: $productId, status: false);
                return;
            }

            Favorite::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'session_id' => null,
            ]);

            $this->dispatch('favorite-updated', productId: $productId, status: true);
            return;
        }

        // Guest session
        $sessionId = $this->getSessionIdentifier();
        $existing = Favorite::where('session_id', $sessionId)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->dispatch('favorite-updated', productId: $productId, status: false);
            return;
        }

        Favorite::create([
            'user_id' => null,
            'product_id' => $productId,
            'session_id' => $sessionId,
        ]);

        $this->dispatch('favorite-updated', productId: $productId, status: true);
    }
}

