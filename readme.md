# Um sistema de roteamento desenvolvido em PHP puro

Sobre o projeto

Este projeto foi desenvolvido durante a construção do meu Trabalho de Conclusão de Curso (TCC). Ele faz parte do sistema principal, que também está disponível no repositório Seu Pedido.

Com ele, é possível:

Registrar rotas GET, POST, PUT e DELETE;
Definir qual controller e método serão executados;
Trabalhar com rotas simples e dinâmicas;
Extrair parâmetros da URL;
Instanciar automaticamente o controller correto;
Renderizar views com Twig.

📂 Como as rotas são armazenadas

Cada rota registrada é salva internamente em um array estruturado.

[
    'get' => [
        '/' => 'HomeController@index',
        '/cliente' => 'HomeController@index'
    ],
    'post' => [
        '/cliente' => 'ClienteController@index'
    ]
]

Isso permite que o Router localize rapidamente a rota correspondente com base no método HTTP e na URL acessada.

Exemplo: 'ClienteController@index'

É dividido em:

Controller: ClienteController
Método: index

E executado de forma semelhante a:

$controller = new ClienteController();
$controller->index();

Rotas dinâmicas

Também é possível trabalhar com parâmetros na URL.

$routes->addRoutes('get', '/cliente/([0-9]+)', 'ClienteController@show');

Se o usuário acessar:

/cliente/15

O parâmetro 15 poderá ser capturado e enviado ao método show().

💬 Feedback

Sugestões e feedbacks são sempre bem-vindos. Este projeto faz parte do meu processo de aprendizado em PHP e desenvolvimento web.