
<?php

    // UserService.php vai ser um serviço para lidar com operações relacionadas a usuários, como registro, login, logout, etc.
    class UserService extends Controller {
        public function index() {
            $this->assign("","");
            return $this->fetch();
        }
        //outros métodos relacionados a usuários, como criar, editar, excluir, etc.
        public function create() {
            // lógica para criar um usuário
            // ...
            return json_encode(["status" => "User created successfully"]);
        }
        public function edit() {
            // lógica para editar um usuário
            // ...
            return json_encode(["status" => "User edited successfully"]);
        }
        public function delete() {
            // lógica para excluir um usuário
            // ...
            return json_encode(["status" => "User deleted successfully"]);
        }
    }
?>    