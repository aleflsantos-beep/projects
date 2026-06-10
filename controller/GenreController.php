<?php
namespace controller;

class GenreController extends Controller {
    //fazer uma fução para listar os generos, por exemplo, para um post específico
    public function index() {
        $this->assign("title","Genres");
        return $this->fetch();
    }
   
}
//outros métodos relacionados a gêneros, como criar, editar, excluir, etc.

?>