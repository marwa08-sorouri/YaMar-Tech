<?php

function e($text){
    return htmlspecialchars($text);
}

function getProduits(){

    $produits = [];

    $file = fopen('data/produits.csv', 'r');

    while(($data = fgetcsv($file, 1000, ',')) !== false){

        $produits[] = [
            'id' => $data[0],
            'nom' => $data[1],
            'prix' => $data[2],
            'image' => $data[3],
            'description' => $data[4]
        ];

    }

    fclose($file);

    return $produits;
}

function getProduitById($id){

    $produits = getProduits();
    foreach($produits as $produit){

        if($produit['id'] == $id){
            return $produit;
        }

    }

    return null;
}

?>
