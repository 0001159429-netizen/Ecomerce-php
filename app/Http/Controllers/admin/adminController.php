<?php

namespace App\Http\Controllers;
use App\Models\Controllers\Controller;

class adminController extends Controller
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
        //$produtos = [
            //["nome"=> "Tenis","preco"=>20,"categoria"=>"Moda Urbana"],
            //["nome"=> "Bermuda","preco"=>30,"categoria"=>"Moda praia"]
        //]

        //return view("produto",compact("produtos"));
    }

}