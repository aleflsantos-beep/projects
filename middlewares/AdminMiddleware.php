<?php

namespace middlewares;

// Middleware para verificar se o usuário é um administrador
//se ele for uma admin ele vai poder acessar a pagina de usuarios e pode editar os usuarios, se ele for um usuario normal ele nao vai poder acessar a pagina de usuarios e nem editar os usuarios
class AdminMiddleware {
    public function handle($request, \Closure $next) {
        if ($request->getMethod() == "POST") {
            // lógica para verificar se o usuário é um administrador
            // por exemplo, você pode verificar um token de autenticação ou uma sessão
            $isAdmin = true; // substitua isso pela lógica real de verificação de administrador

            if (!$isAdmin) {
                return json_encode(["error" => "Access denied. Admins only."]);
            }
        }
        return $next($request);
    }
}
?>