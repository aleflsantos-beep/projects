<?php

class WorkController {
    // métodos para manipular trabalhos, como criar, editar, excluir, etc.
    public function __construct() {
        // lógica de autenticação, por exemplo, verificar se o usuário está logado
        // ...
    }
    public function index() {
        $this->assign("","");
        return $this->fetch();
    }
    //aqui você pode adicionar outros métodos relacionados a trabalhos, como criar, editar, excluir, etc.
}
?>