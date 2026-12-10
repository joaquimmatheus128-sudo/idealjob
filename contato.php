<?php
$status = '';
$statusType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $empresa = trim($_POST['empresa'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');
    $honeypot = trim($_POST['website'] ?? '');
    $destinatario = getenv('IDEALJOB_CONTACT_EMAIL');

    if ($honeypot !== '') {
        $status = 'Não foi possível enviar sua mensagem. Tente novamente.';
        $statusType = 'erro';
    } elseif ($nome === '' || $mensagem === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status = 'Confira seu nome, e-mail e mensagem antes de enviar.';
        $statusType = 'erro';
    } elseif (!$destinatario || !filter_var($destinatario, FILTER_VALIDATE_EMAIL)) {
        $status = 'O formulário ainda não está configurado. Entre em contato pelo WhatsApp.';
        $statusType = 'erro';
    } else {
        $titulo = $assunto !== '' ? $assunto : 'Nova mensagem pelo site';
        $corpo = "Nome: {$nome}\nE-mail: {$email}\nWhatsApp: {$telefone}\nEmpresa: {$empresa}\nAssunto: {$assunto}\n\nMensagem:\n{$mensagem}";
        $cabecalhos = [
            'From: Ideal Job <no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '>',
            'Reply-To: ' . $email,
            'Content-Type: text/plain; charset=UTF-8',
        ];
        $assuntoCodificado = '=?UTF-8?B?' . base64_encode($titulo) . '?=';

        if (mail($destinatario, $assuntoCodificado, $corpo, implode("\r\n", $cabecalhos))) {
            $status = 'Mensagem enviada! Em breve entraremos em contato.';
            $statusType = 'sucesso';
            $_POST = [];
        } else {
            $status = 'Não foi possível enviar agora. Tente novamente ou fale conosco pelo WhatsApp.';
            $statusType = 'erro';
        }
    }
}

function campo(string $nome): string
{
    return htmlspecialchars($_POST[$nome] ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fale com a Ideal Job</title>
    <meta name="description" content="Entre em contato com a Ideal Job e conheça nossas soluções em Segurança e Saúde no Trabalho.">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="cabecalho">
        <nav class="menu-topo" aria-label="Menu principal">
            <a class="marca" href="index.html" aria-label="Ideal Job, início"><span>Ideal<br>Job.</span><svg class="peixe-marca" viewBox="0 0 48 20" aria-hidden="true"><path d="M2 10c8-8 22-8 32 0-10 8-24 8-32 0Zm32 0 12-7v14l-12-7Z" /></svg></a>
            <ul class="links-menu">
                <li><a href="index.html">Home</a></li>
                <li><a href="index.html#sobre">Sobre</a></li>
                <li><a href="index.html#saude-mental">Serviços</a></li>
                <li><a href="contato.php" aria-current="page">Contato</a></li>
            </ul>
            <div class="links-sociais" aria-label="Redes sociais">
                <a href="https://wa.me/" aria-label="WhatsApp"><img src="assets/Brand Whatsapp.svg" alt=""></a>
                <a href="https://instagram.com/" aria-label="Instagram"><img src="assets/Brand Instagram.svg" alt=""></a>
            </div>
        </nav>
    </header>
    <main class="pagina-contato">
        <section class="painel-contato" aria-labelledby="titulo-contato">
            <div class="intro-contato">
                
                <span class="etiqueta-contato">Estamos aqui para ajudar</span>
                <h1 id="titulo-contato">Vamos conversar?</h1>
                <p>Conte um pouco sobre o que sua empresa precisa. Nossa equipe responde o mais breve possível.</p>
                <div class="canais-contato">
                    <article class="cartao-canal canal-whatsapp">
                        <h2><img src="assets/Brand Whatsapp.svg" alt=""> WhatsApp</h2>
                        <p>Prefere falar diretamente? Converse com a nossa equipe.</p>
                        <a href="https://wa.me/">Iniciar conversa <span aria-hidden="true">→</span></a>
                    </article>
                    <article class="cartao-canal canal-instagram">
                        <h2><img src="assets/Brand Instagram.svg" alt=""> Instagram</h2>
                        <p>Conteúdos e novidades sobre saúde e segurança no trabalho.</p>
                        <a href="https://instagram.com/">Acompanhar a Ideal Job <span aria-hidden="true">→</span></a>
                    </article>
                </div>
                <p class="frase-contato">Cuidar de pessoas é o que<br>move a gente.</p>
            </div>
            <form class="formulario-contato" method="post" action="contato.php">
                <h2>Envie sua mensagem</h2>
                <p class="subtitulo-formulario">Conte um pouco sobre o que sua empresa precisa.</p>
                <?php if ($status !== ''): ?>
                    <p class="retorno-formulario <?= $statusType ?>" role="status"><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <div class="campo-escondido" aria-hidden="true"><label for="website">Não preencha este campo</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
                <div class="campos-contato">
                    <div class="campo-contato campo-largo"><label for="nome">Nome completo</label><input id="nome" name="nome" type="text" placeholder="Como você se chama?" autocomplete="name" value="<?= campo('nome') ?>" required></div>
                    <div class="campo-contato"><label for="email">E-mail</label><input id="email" name="email" type="email" placeholder="voce@empresa.com.br" autocomplete="email" value="<?= campo('email') ?>" required></div>
                    <div class="campo-contato"><label for="telefone">WhatsApp</label><input id="telefone" name="telefone" type="tel" placeholder="(00) 00000-0000" autocomplete="tel" value="<?= campo('telefone') ?>"></div>
                    <div class="campo-contato"><label for="empresa">Empresa</label><input id="empresa" name="empresa" type="text" placeholder="Nome da sua empresa" autocomplete="organization" value="<?= campo('empresa') ?>"></div>
                    <div class="campo-contato"><label for="assunto">Assunto</label><select id="assunto" name="assunto"><option value="">Como podemos ajudar?</option><option value="Segurança do trabalho" <?= (($_POST['assunto'] ?? '') === 'Segurança do trabalho') ? 'selected' : '' ?>>Segurança do trabalho</option><option value="Saúde mental e riscos psicossociais" <?= (($_POST['assunto'] ?? '') === 'Saúde mental e riscos psicossociais') ? 'selected' : '' ?>>Saúde mental e riscos psicossociais</option><option value="Outro assunto" <?= (($_POST['assunto'] ?? '') === 'Outro assunto') ? 'selected' : '' ?>>Outro assunto</option></select></div>
                    <div class="campo-contato campo-mensagem"><label for="mensagem">Como podemos ajudar? <span>*</span></label><textarea id="mensagem" name="mensagem" rows="5" required><?= campo('mensagem') ?></textarea></div>
                </div>
                <button class="botao-enviar-contato" type="submit">Enviar mensagem <span aria-hidden="true">→</span></button>
                <p class="privacidade-contato">Ao enviar, você autoriza o uso dos dados informados<br>para que a Ideal Job entre em contato sobre sua solicitação.</p>
            </form>
        </section>
    </main>
    <footer class="rodape rodape-contato">
        <div class="conteudo-rodape">
            <div class="rodape-marca-contato"><a class="marca marca-rodape-texto" href="index.html"><span>Ideal<br>Job.</span><svg class="peixe-marca" viewBox="0 0 48 20" aria-hidden="true"><path d="M2 10c8-8 22-8 32 0-10 8-24 8-32 0Zm32 0 12-7v14l-12-7Z" /></svg></a><p>Cuidando de pessoas.<br>Fortalecendo empresas.</p></div>
            <div class="linha-rodape"></div>
            <div class="conteudo-rodape-principal">
                <nav class="navegacao-rodape" aria-label="Navegação do rodapé"><h2>Navegação</h2><a href="index.html">Início</a><a href="index.html#sobre">Sobre nós</a><a href="index.html#saude-mental">Nossos serviços</a><a href="index.html#nr1">NR-1</a></nav>
                <div class="contato-rodape"><h2>Contato</h2><p><a href="contato.php">Entre em contato conosco</a></p><div class="links-sociais-rodape"><a href="https://wa.me/" aria-label="WhatsApp"><img src="assets/Brand Whatsapp.svg" alt=""></a><a href="https://instagram.com/" aria-label="Instagram"><img src="assets/Brand Instagram.svg" alt=""></a></div></div>
            </div>
            <div class="linha-rodape linha-inferior-rodape"></div><p class="direitos-autorais">© 2026 Ideal Job. Todos os direitos reservados.</p>
        </div>
    </footer>
</body>
</html>
