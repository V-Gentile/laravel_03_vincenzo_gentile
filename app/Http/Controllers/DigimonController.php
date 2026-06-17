<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DigimonController extends Controller
{
        public function digidex() {

    $digimon = [
        ['mon' => 'Agumon', 'type' => 'Reptile', 'level' => 'Rookie', 'img' => 'agumon.png'],
        ['mon' => 'Veemon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'veemon.png'],
        ['mon' => 'Guilmon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'guilmon.png'],
        ['mon' => 'Shoutmon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'shoutmon.png'],
    ];
    return view('digimon.digidex', ['digidex'=>$digimon]);
}

public  function digimondettagli($mon) {
    $digimons = [
        ['mon' => 'Agumon', 'type' => 'Reptile', 'level' => 'Rookie', 'img' => 'agumon.png'],
        ['mon' => 'Veemon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'veemon.png'],
        ['mon' => 'Guilmon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'guilmon.png'],
        ['mon' => 'Shoutmon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'shoutmon.png'],
    ];
    foreach ($digimons as $singolo_digimon) {
        
        if ($mon === $singolo_digimon['mon']) {
            
            return view('digimon.digimon-dettagli', ['digimon' => $singolo_digimon]);
        }
    }
    

}
}
