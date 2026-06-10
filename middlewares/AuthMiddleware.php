<?php

namespace middlewares;

class AuthMiddleware {
    public function handle($request, \Closure $next) {
        // lógica de autenticação, por exemplo, verificar se o usuário está logado
        // ...
        if ($request->getMethod() == "POST") {
            if (isset($_POST["username"]) && isset($_POST["password"])) {
                $username = $_POST["username"];
                $password = $_POST["password"];
                // lógica para verificar as credenciais do usuário
                // por exemplo, você pode verificar um banco de dados ou um arquivo de usuários
                $isAuthenticated = true; // substitua isso pela lógica real de autenticação

                if (!$isAuthenticated) {
                    return json_encode(["error" => "Authentication failed. Invalid credentials."]);
                }
            } else {
                return json_encode(["error" => "Authentication failed. Missing username or password."]);
            }
        } else if ($request->getMethod() == "GET") {
            // lógica para verificar se o usuário está logado, por exemplo, verificando uma sessão ou um token de autenticação
            $isAuthenticated = true; // substitua isso pela lógica real de verificação de autenticação

            if (!$isAuthenticated) {
                return json_encode(["error" => "Authentication failed. User not logged in."]);
            }
        } else if ($request->getMethod() == "POST") {
            // lógica para lidar com o logout do usuário, por exemplo, destruindo a sessão ou invalidando o token de autenticação
            // ...
            return json_encode(["status" => "Logout successful"]);
        } else if ($request->getMethod() == "") {
            $isAuthenticated = true; // substitua isso pela lógica real de verificação de autenticação
            if (!$isAuthenticated) {
                return json_encode(["error" => "Authentication failed. User not logged in."]);
            }

        }    
        return $next($request);
    }
}
?>