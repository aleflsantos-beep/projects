<?php
namespace middleware;

class ReviewService {
    public function handle($request, \Closure $next) {
        // lógica para lidar com avaliações, por exemplo,
        //  verificar se o usuário está autenticado, validar os dados da avaliação
        //  etc.
        // ...
       //Abaixo estar o exemplo usado e method para revews das obras
       $review = new Review();
       $review->review_id = $request->review_id;
       $review->user_id = $request->user_id;
       $review->user_name = $request->user_name;
       $review->user_email = $request->user_email;
       $review->user_phone = $request->user_phone;
       $review->user_address = $request->user_address;
       $review->user_city = $request->user_city;
       
        return $next($request);
    }
}
?>