<?php
// RateLimitMiddleware.php vai ser um middleware para limitar o número de requisições que um usuário pode fazer em um determinado período de tempo, para evitar abusos e sobrecarga no servidor.
namespace middlewares;
//vai esta usando o jwt para limitar o numero de requisições que um usuário pode fazer em um determinado período de tempo, para evitar abusos e sobrecarga no servidor.
class RateLimitMiddleware {
    public function handle($request, \Closure $next) {
        if ($request->getMethod() === "POST") {
            // lógica para limitar o número de requisições, por exemplo, usando um contador em cache ou um banco de dados
            $isRateLimited = false; // substitua isso pela lógica real de limitação de taxa

            if ($isRateLimited) {
                return json_encode(["error" => "Too many requests. Please try again later."]);
            }
        }
        return $next($request);
    }

}


?>