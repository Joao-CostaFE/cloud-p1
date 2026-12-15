{{-- Mostra o meu nome, numero, versao, contentor e o pedido (requisito 8). --}}
<p>João Victor Dionisio da Costa · a22607200 · Versão: {{ config('app.version') }} · Contentor: {{ config('app.container') }}</p>
<p>Caminho do pedido: browser → DNS → firewall da cloud → firewall da VM → Nginx (HTTPS) → contentor</p>
<p>Pedido recebido: {{ request()->method() }} {{ request()->getRequestUri() }}</p>
