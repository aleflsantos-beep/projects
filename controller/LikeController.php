<?php

namespace controller;

class LikeController {
    public function index() {
        $this->assign("","");
        //aqui você pode adicionar lógica para listar curtidas, por exemplo, para um post específico
        //exemplo de como listar curtidas, você pode personalizar a lógica conforme necessário
        return $this->fetch();
    }
    //outros métodos relacionados a curtidas, como criar, editar, excluir, etc.
    public function create() {
        // lógica para criar uma curtida
        // ...
        return json_encode(["status" => "Like created successfully"]);
    }
    public function edit() {
        // lógica para editar uma curtida
        // ...
        return json_encode(["status" => "Like edited successfully"]);
    }
    public function delete() {
        // lógica para excluir uma curtida
        // ...
        return json_encode(["status" => "Like deleted successfully"]);
    }
}
?>