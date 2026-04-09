<?php

namespace App\Http\Controllers;
use App\Models\Produtos;

class WebsiteController extends Controller
{
    //Listar todos os usuários
    public function home()
    {
        $produtos = [
        ["nome"=>"Xit","preco"=>1000000.00,"categoria"=>"Martado"],
        ["nome"=>"Rafael","preco"=>155.00,"categoria"=>"César"],
        ["nome"=>"Free Fire","preco"=>150.00,"categoria"=>"Martado"],
        ["nome"=>"Naruto","preco"=>90.00,"categoria"=>"César"],
        ["nome"=>"Naruto","preco"=>90.00,"categoria"=>"César"]
        ];

    
        return view("home",compact("produtos"));
    }

    public function produtos()
    {
        $produtos = [
            ["nome"=> "Tenis","preco"=>20,"categoria"=>"Moda Urbana"],
            ["nome"=> "Bermuda","preco"=>30,"categoria"=>"Moda praia"]
        ];

        return view("produto",compact("produtos"));
    }

    public function carrinho(){
        return view("carrinho");
    }

     public function checkout(){
        return view("checkout");
    }

     public function catalogo(){
        $produtos = Produtos::get();

        return view ("catalogo", compact('catalogo'));
    }

     public function contato(){
        return view("contato");
    }



    
}

