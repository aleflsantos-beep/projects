<?php
namespace middleware;

class LikeService {
    public function handle($request, \Closure $next) {
        // lógica para lidar com curtidas, por exemplo,
        //  verificar se o usuário está autenticado, validar os dados da curtida
        //  etc.
        // ...
        if ($request->isMethod("post")) {
            $request->user()->like();
            $next($request);
        } else if ($request->isMethod("delete")) {
            $request->user()->unlike();
            $next($request);
        } else {
            $next($request);
        }
        return $next($request);
    }
}
?>