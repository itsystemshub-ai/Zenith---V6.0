<?php

namespace App\Listeners;

use App\Events\ProductCreated;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Event;
use Illuminate\Events\Attributes\Listen;

#[Listen(ProductCreated::class)]
class SendProductCreatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(ProductCreated $event): void
    {
        $product = $event->product;

        Log::info("Producto creado: {$product->name}");

        // Notificar a los administradores
        $admins = User::role('admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(new NewOrderNotification(
                $product,
                "El producto '{$product->name}' ha sido creado en el sistema."
            ));
        }
    }
}
