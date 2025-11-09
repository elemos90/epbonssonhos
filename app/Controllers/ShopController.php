<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Setting;

class ShopController extends Controller
{
    /**
     * Página da loja
     */
    public function index()
    {
        $settingModel = new Setting();
        $settings = $settingModel->getAll();
        
        // Por enquanto, uma página simples
        // Futuramente pode incluir uniformes, livros, material escolar, etc.
        return $this->view('shop.index', [
            'pageTitle' => 'Loja Escolar',
            'settings' => $settings
        ]);
    }
    
    /**
     * Carrinho de compras
     */
    public function cart()
    {
        // Implementar carrinho de compras
        return $this->view('shop.cart', [
            'pageTitle' => 'Carrinho de Compras'
        ]);
    }
    
    /**
     * API: Obter quantidade de items no carrinho
     */
    public function cartCount()
    {
        // Por enquanto retornar 0
        // Futuramente buscar da sessão ou BD
        $count = $_SESSION['cart_count'] ?? 0;
        
        return $this->json(['count' => $count]);
    }
}
