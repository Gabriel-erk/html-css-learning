<?php
require_once 'src/Domain/Model/User.php';
require_once 'src/Domain/Repository/UserRepository.php';
require_once 'src/Infrastructure/Persistence/ConnectionCreator.php';
require_once 'src/Infrastructure/Repository/UserPdoRepository.php';

use Culturama\src\Domain\Model\User;
use Culturama\src\Infrastructure\Persistence\ConnectionCreator;
use Culturama\src\Infrastructure\Repository\UserPdoRepository;

$connection = ConnectionCreator::createConnection();
$userPdoRepository = new UserPdoRepository($connection);
if ($_POST['create']) {
    try {
        // aqui foram realizadas 3 validações (se o campo age é um inteiro, se o campo email é um e-mail e se o campo imageUrl é de fato uma url, seria possível e o ideal era realizarmos uma validação de todos os campos aqui presentes, validar caracteres, formato que foi enviado (como, por exemplo, número de telefone, se não foi enviado no formato correto ou se não tem os caracteres suficientes, se o campo nome possui os caracteres suficientes, etc. pois como vimos com o instrutor, a validação é sempre no back-end, pois, as informações podem ser facilmente manipuladas no front-end para não serem enviadas de acordo com as validações que ele mesmo impôs, manobra que não é possível no back-end, diferente do front, os dados precisam de seguir as regras do back-end, podemos até receber informações de outras fontes como o front, mas nunca a deixaremos PASSAR para o banco (coisa que é fácil de burlar no front, pode-se enviar informações de diferentes lugares e burlar validações de caracteres e etc.)) porém, este processo de maneira manual seria bem trabalhoso, ainda mais depois que eu vi como isso é fácil com Laravel, mas fica aqui de aprendizado e de conhecimento de que é, sim, possível realizar essas validações
        if (filter_input($_POST['age'], FILTER_VALIDATE_INT) && filter_input($_POST['email'], FILTER_VALIDATE_EMAIL) && filter_input($_POST['imageUrl'], FILTER_VALIDATE_URL)) {
            $user = new User(
                    $_POST['id'],
                    $_POST['name'],
                    $_POST['age'],
                    new DateTimeImmutable($_POST['birth_date']),
                    $_POST['email'],
                    $_POST['phoneNumber'],
                    $_POST['imageUrl'],
                    $_POST['gender'],
                    $_POST['marital_status'],
                    $_POST['state'],
                    $_POST['city']
            );
            if ($userPdoRepository->insert($user)) {
                header('Location: /?sucesso=true');
                // se não matarmos a execução do programa aqui, ele vai continuar rodando mesmo fazendo o redirecionamento para outra página na linha acima
                exit();
            }
        }

        header('Location: /?sucesso=0');
        exit();
    } catch (Exception $e) {
        $message = $e->getMessage();
        header("Location: /?erro=$message");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<!-- cabeça da página, responsável por todas as configurações da página, aqui ficarão informações importantes para o navegador ex: configurações de fontes, arquivos externos (css, scss...) informações, que, na maioria das vezes, não são visíveis para os usuarios (vale exceções de tag title e tag link com relationship (atributo rel) de icon (rel=icon)-->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--  maioria dos itens dentro da tag head == itens de configuração, abaixo estamos dizendo que a relação (no atributo rel == relationship) do link abaixo com a nossa página é de ícone, logo, o valor que estiver no nosso href (o que o caminho que ele estiver apontando retornar) será interpretado pelo navegador como o ÍCONE da nossa página  -->
    <link rel="icon" href="img/culturama-favico.png">
    <link rel="stylesheet" href="css/style.css">
    <!-- Atributo relationship = preconnect nos diz: está sendo feita uma pré-conexão com a api do Google Fonts (como sabemos? Por conta do valor do href desta tag html link com o valor do atributo relationship = preconnect, já sabemos que está sendo feita uma pré-conexão, agora, com quem e aonde, é o valor do atributo href que vai dizer, e nesse caso, está dizendo que é uma api do Google Fonts  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <!--  outra pré-conexão, porém, desta vez, com fontes gestáticas  -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!--  link de conexão com fonte + definição de relacionamento com a página == folha de estilos  -->
    <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap"
          rel="stylesheet">
    <title>Pesquisa Culturama</title>
</head>
<!-- body, onde todas as informações aqui presentes, serão vistas pelo usuário-->
<body>
<main>
    <!-- cabeçalho da página -->
    <header>
        <!--  a imagem abaixo não é de baixa qualidade, porém, quando se aumenta ela além do que foi programada para (por exemplo, o seu tamanho original é 400x200 e nós alteramos as medidas no css para 800x600), ela ficará 'estourada', em outras palavras, ele perderá qualidade -->
        <img src="/img/logo-culturama.png" alt="logo culturama">
        <h1>Pesquisa Online</h1>
    </header>
    <section>
        <!-- sintaxe padrão de quando se usa a tag form: campo (input, textarea...) e botão de enviar (button type submit)-->
        <!-- atributo da tag html form 'action' recebe uma URL como valor, que é o destino para onde os dados preenchidos no formulário abaixo serão enviados (ex laravel: enviarei para uma URL que irá disparar o método store do meu controller  -->
        <!-- método de envio GET, pega os dados do formulário e os insere na URL, então, por exemplo, caso o formulário abaixo tenha um input com o atributo 'name' com o valor de 'email', ao preencher este input com um valor e clicar em submit, este 'name' (==email) juntamente do valor alocado no campo vai parar na URL do site-->
        <!-- método de envio POST é enviado em formato de cabeçalho/array associativo e não fica exposto na URL-->
        <!-- enctype='multipart/form-data' diz que nesse formulário estarei trabalhando com envio de arquivos -->
        <form action="" method="get" enctype="multipart/form-data">
            <!-- semântica com formulários (semântica == quando queremos DIZER alguma coisa, quando queremos comunicar algo para o navegador e os mecanismos de buscas relacionados ao mesmo, e aqui, explicarei sobre o que a tag semântica fieldset faz)-->
            <!-- fieldset diz para o navegador que dentro da abertura e fechamento da suas tags estará começando um CONJUNTO de elementos/conjunto sobre determinado assunto que começara na ABERTURA dessa tag html semântica chamada fieldset, que quer dizer: esses inputs um abaixo do outro (conjunto) dentro de fieldset possuem RELAÇÃO SEMÂNTICA (relação de SIGNIFICADO, ou seja, o significado de cada campo aqui está conectado com o outro campo, pois todos eles pertencem a uma única Entidade/Model (Usuário))  -->
            <!-- obs: gerará uma 'borda' em volta dos inputs dentro deste fieldset -->
            <!-- obs: aqui criamos uma 'seção' de campos input e foi envolvida dentro do fieldset todos os inputs que fazem parte deste mesmo grupo (Dados Pessoais), para saber a qual grupo estes inputs pertencem, é só olhar o conteúdo da tag html legend (que diz que este grupo de conteúdo/inputs dentro da tag fieldset que o legend com o texto 'Dados Pessoais' está pertence a 'Dados pessoais'-->
            <!-- tag button fica de fora, pois não possui relação semântica com os inputs -->
            <fieldset>
                <!-- tag que age como uma espécie de legenda (traduzindo legend do inglês), onde a sua principal funcionalidade é dar uma descrição GERAL do conjunto de conteúdo semântico presente no fieldset atual-->
                <!-- que aparecerá no HTML como um h2-->
                <legend>Dados Pessoais</legend>
                <!-- criamos um 'label', elemento HTML responsável por adicionar um texto próximo da nossa tag input abaixo (tanto ao lado, ou acima) onde o atributo for é para representar a qual input html este mesmo label pertence (neste caso aqui, pertence ao input html com o atributo name preenchido com 'userName' (pois usamos o mesmo valor do atributo 'name' do input html que queremos que o label pertença)-->
                <!-- obs: agora o 'for' do label aponta diretamente para o ID do input abaixo/dentro dele, permitindo uma melhor 'acessibilidade' para o usuário, logo, quando o usuário clicar no texto do label, no exemplo abaixo, caso o usuário clicar no texto 'Nome' ao invés de clicar diretamente no input a qual este texto pertence, o navegador já vai redirecionar para o input e o mesmo será selecionado (mesmo que ele não seja clicado e sim, o input dele) -->
                <!-- obs2: o valor do for do label pode apontar tanto para o atributo 'name' quanto para o 'id' que o resultado será o mesmo descrito acima, porém, como boas práticas, manter a referência ao ID do input para ter uma 'separação de papéis'-->
                <label for="name">Nome:</label>
                <!-- atributo 'name' indica QUEM é este campo que estamos manipulando, é algo parecido com um 'id', poderemos localizar este input/saber de onde recebemos alguma informação por conta do valor deste atributo 'name' obs: sempre com nomes em inglês -->
                <input type="text" name="userName" id="name" required>
                <br>
                <!-- forma resumida de utilizar o label + input, da maneira abaixo, envolvendo o input entre as tags do label, o for='nameDaSuaTagAqui' (como descrito no exemplo do input acima) é omitido, obs: nos dois exemplos aqui de label + for, ambos possuem um comportamento em comum: ao clicar no texto do label, o campo input recebe o foco -->
                <label>
                    Idade:
                    <!-- informando que os valores mínimos e máximos deste input com nome de 'age' e permitindo apenas valores númericos pode ter é 12 e 100-->
                    <input type="number" name="userAge" id="age" min="12" max="100" required>
                </label>
                <br>
                <label>
                    Birth Date:
                    <input type="date" name="userBirthDate" id="birthDate" required>
                </label>
                <br>
                <label>
                    Email:
                    <input type="email" name="userEmail" id="email" required>
                </label>
                <br>
                <label>
                    <!-- tipo tel específico para telefone, atributo name do input já está associado ao label pelo fato do input estar dentro da abertura e fechamento do label e atributo novo (pattern == padrão) está indicando 2 coisas, onde a primeira é que só podemos utilizar numéros entre 0-9 (com [0-9]) e que o número máximo de caracteres permitido neste campo é 11 (em {11})-->
                    <input type="tel" name="userPhoneNumber" id="phoneNumber" pattern="[0-9]{14}"
                           placeholder="(11) 11111-1111">
                </label>
                <br>
                <label>
                    Upload de foto
                    <!-- criando um input do tipo file (arquivo) e para definir o tipo de arquivo que é permitido enviar, usamos o atributo accept e colocamos o valor image e logo em seguida /* para indicar que é permitido QUALQUER tipo de imagem (.png .jpg, etc.)-->
                    <input type="file" accept="image/*" name="userImage" id="image" required>
                </label>
            </fieldset>

            <!-- iniciando outro grupo de inputs, porém os inputs presentes dentro do fieldset abaixo pertencem ao grupo de inputs (campos nomeados que receberão informações digitadas pelo usuário) chamado 'Perfil', como a tag semântica html legend descreve abaixo -->
            <fieldset>
                <legend>Perfil</legend>

                <p>Gênero:</p>
                <!-- texto ficando APÓS o input agora, pois o formato de exibição desejado agora é: input (bolinha de seleção que o tipo RADIO nos entrega) e depois o texto-->
                <!-- tag value permite que seja atribuito um VALOR diretamente à aquele campo, logo, quando for acionado o botão do tipo submit deste formulário e o input abaixo do tipo radio estiver SELECIONADO, o valor que será passado para o backend/URL será: userGender = Feminino, caso tenha ouro valor, será passado o outro valor (userGender, pois é o name deste input abaixo) -->
                <label>
                    <input type="radio" name="userGender" id="fem" value="Feminino">
                    Feminino
                </label>

                <label>
                    <input type="radio" name="userGender" id="masc" value="Masculino">
                    Masculino
                </label>

                <label>
                    <input type="radio" name="userGender" id="notInformed" value="NotInformed">
                    Prefino não informar
                </label>

                <br>

                <label>
                    Estado Civil:
                    <!-- lista suspensa (pois é uma 'lista flutuante) que o select nos permite construir-->
                    <select name="userMaritalStatus" id="maritalStatus">
                        <!-- texto que será apresentado, meramente ilustrativo para induzir o usuário a clicar aqui e selecionar uma das opções que consideramos 'válidas' (casado, solteiro...), caso ele deixe marcado nesta 'opção' com o atributo value em 'notInformed' seja enviada por este formulário quando o botão do tipo submit for clicado no final do formulário, saberemos que o usuário não colocou a opção desejada e faremos o tratamento disso no back-end e devolveremos uma resposta para o front -->
                        <option value="notInformed">Selecione...</option>
                        <option value="casado">Casado</option>
                        <option value="solteiro">Solteiro</option>
                        <option value="divorciado">Divorciado</option>
                        <option value="uniaoEstavel">União estável</option>
                    </select>
                </label>

                <label>
                    Estado (UF):
                    <select id="state" name="userState" required>
                        <!-- selected disabled diz que, após o usuário selecionar outra opção, ele não pode voltar para esta aqui, não pode selecionar esse 'option de instrução' que deixamos -->
                        <option value="" selected disabled>Selecione um estado</option>
                        <option value="AC">Acre</option>
                        <option value="AL">Alagoas</option>
                        <option value="AP">Amapá</option>
                        <option value="AM">Amazonas</option>
                        <option value="BA">Bahia</option>
                        <option value="CE">Ceará</option>
                        <option value="DF">Distrito Federal</option>
                        <option value="ES">Espírito Santo</option>
                        <option value="GO">Goiás</option>
                        <option value="MA">Maranhão</option>
                        <option value="MT">Mato Grosso</option>
                        <option value="MS">Mato Grosso do Sul</option>
                        <option value="MG">Minas Gerais</option>
                        <option value="PA">Pará</option>
                        <option value="PB">Paraíba</option>
                        <option value="PR">Paraná</option>
                        <option value="PE">Pernambuco</option>
                        <option value="PI">Piauí</option>
                        <option value="RJ">Rio de Janeiro</option>
                        <option value="RN">Rio Grande do Norte</option>
                        <option value="RS">Rio Grande do Sul</option>
                        <option value="RO">Rondônia</option>
                        <option value="RR">Roraima</option>
                        <option value="SC">Santa Catarina</option>
                        <option value="SP">São Paulo</option>
                        <option value="SE">Sergipe</option>
                        <option value="TO">Tocantins</option>
                    </select>
                </label>

                <label>
                    Cidade:
                    <input type="text" name="userCity" id="city" max="20" required>
                </label>
            </fieldset>

            <fieldset>
                <legend>
                    Hábitos
                </legend>
                <p>Redes Sociais:</p>
                <label>
                    <input type="checkbox" name="social" id="instagram" value="Instagram">
                    Instagram
                </label>
                <br>
                <label>
                    <input type="checkbox" name="social" id="facebook" value="Facebook">
                    Facebook
                </label>
                <br>
                <label>
                    <input type="checkbox" name="social" id="linkedin" value="LinkedIn">
                    LinkedIn
                </label>
                <br>
                <label>
                    <input type="checkbox" name="social" id="x" value="X">
                    X
                </label>
                <br>
                <p>Estilo Musical:</p>
                <label>
                    <!-- atributo list possui como valor o ID da nossa lista de dados (datalist) que será usada para fazer autocomplete enquanto o usuário digita (caso digite algo, será sugerida uma opção para ele apenas dar tab na opção desejada) ou opções (como uma lista suspensa) para ele simplesmente escolher qual deseja-->
                    <!--  -->
                    <input list="styleTypes" type="text" name="userMusicStyle" id="musicStyle" required>
                    <!-- tag HTML (marcador/html) abaixo chamado datalist é uma lista de dados que será relacionada ao input acima -->
                    <!-- o atributo id aqui é um pouco diferente, ele será usado no atributo 'list' que será colocado no input (que eu quero referenciar, no caso o input da linha acima, com id = musicStyle, onde estarei basicamente dizendo para o input: use a lista de dados (datalist) com este id (id da datalist abaixo = 'styleTypes') para fazer autocomplete/sugestões (uma das principais funções do datalist é essa, fazer um autocomplete enquanto o usuário digita/dar opções para ele selecionar (as opções serão os dados que colocaremos entre a abertura e fechamento da tag HTML 'datalist' abaixo -->
                    <datalist id="styleTypes">
                        <!-- estrutura aqui semalhante a um select, porém, aqui não é necessário realizar um fechamento da tag option, pois não iremos escrever nada e só usaremos o atributo 'value' -->
                        <option value="Rock">
                        <option value="MPB">
                        <option value="Pop">
                        <option value="Samba">
                        <option value="Sertanejo">
                        <option value="R&B">
                    </datalist>
                </label>
            </fieldset>

            <fieldset>
                <legend>Opinião</legend>
                <p>O que você acha da qualidade do nosso serviço?</p>
                <!-- radios de escolha única -->
                <label>
                    Ótima
                    <input type="radio" name="userOpinion" id="opinion" value="Ótima">
                </label>
                <br>
                <label>
                    Boa
                    <input type="radio" name="userOpinion" id="opinion" value="Boa">
                </label>
                <br>
                <label>
                    Regular
                    <input type="radio" name="userOpinion" id="opinion" value="Regular">
                </label>
                <br>
                <label>
                    Ruim
                    <input type="radio" name="userOpinion" id="opinion" value="Ruim">
                </label>
                <br>
                <label>
                    Escreva a sua opinião:
                    <textarea name="userCommentary" id="commentary" placeholder="Digite aqui..."></textarea>
                </label>
            </fieldset>

            <fieldset>
                <legend>Confirmações</legend>
                <label>
                    <input type="checkbox" name="userLgpd" id="userLgpdTerm" value="accepted" required>
                    Eu aceito participar da pesquisa
                </label>
                <label>
                    <input type="checkbox" name="userGetResult" id="getResult" value="accepted">
                    Desejo receber o resutado por e-mail
                </label>
            </fieldset>
            <!-- neste button aplicamos o type submit, pois ele vai ENVIAR alguma coisa (neste caso, enviará as informações dos campos do formulário em que estamos agora-->
            <button type="submit" name="create">Enviar</button>
            <!-- type reset literalmente RESETA/LIMPA as informações do formulário, ele remove todas as informações que foram preenchidas por um usuário, deixando todos os inputs preenchidos (textarea, text, number, checkbox, radio...) vazios, sem informações, pronto para ser preenchido novamente -->
            <button type="reset" name="create">Limpar</button>
        </form>
    </section>
</main>
</body>
</html>