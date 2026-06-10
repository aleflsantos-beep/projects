<?php
namespace middleware;
//AuthMiddleware.php vai ser um middleware para verificar se o usuário está autenticado antes de permitir o acesso a
//  determinadas rotas ou recursos.

  //abaixo tem o código do AuthMiddleware.php, AdminMiddleware.php e RateLimitMiddleware.php, 
  // que são middlewares para autenticação, verificação de administrador e limitação de taxa
  // respectivamente. Esses middlewares podem ser usados para proteger rotas específicas em seu aplicativo
  //  garantindo que apenas usuários autenticados ou administradores possam acessar determinados recursos
  //  e limitando o número de requisições para evitar abusos.

  class CommentService {
    public function handle($request, \Closure $next) {
        // lógica para lidar com comentários, por exemplo, verificar se o usuário está autenticado, validar os dados do comentário
        //  etc.
        // ...
        //aqui esta uma com a condicional para verificar se o usuário é o dono do comentário antes de permitir
        // que ele salve o comentário, caso contrário, ele retorna um erro de autorização. 
        // Você pode personalizar a lógica conforme necessário, por exemplo, permitindo que administradores editem 
        // comentários de outros usuários ou implementando outras regras de negócios relacionadas aos comentários.
        $comment = $request->comment;
        if ($comment->user_id == auth()->user()->id) {
            $comment->user_id = auth()->user()->id;
            $comment->save();
            return json_encode(["status" => "Comment saved successfully"]);
        } else {
            return json_encode(["error" => "Unauthorized. You can only save comments for yourself."]);
        }


        return $next($request);
    }

}


?>
