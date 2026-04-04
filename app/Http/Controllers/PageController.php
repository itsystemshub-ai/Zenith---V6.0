<?php

namespace App\Http\Controllers;

use App\Notifications\ContactMessageNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{
    /**
     * Página de contacto
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Enviar formulario de contacto
     */
    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // En producción, aquí se enviaría un email o se crearía un ticket
        Log::info('Mensaje de contacto recibido', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        // Notificar a los administradores
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new ContactMessageNotification(
                $validated['name'],
                $validated['email'],
                $validated['subject'],
                $validated['message']
            ));
        }

        return redirect()->route('contact')
            ->with('success', 'Mensaje enviado exitosamente. Nos pondremos en contacto contigo pronto.');
    }

    /**
     * Página nosotros
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Página de login (redirige a login de Breeze)
     */
    public function login()
    {
        return redirect()->route('login');
    }

    /**
     * Búsqueda avanzada y catálogo técnico paramétrico
     */
    public function catalogoTecnico()
    {
        return view('pages.catalogo-tecnico');
    }
}
