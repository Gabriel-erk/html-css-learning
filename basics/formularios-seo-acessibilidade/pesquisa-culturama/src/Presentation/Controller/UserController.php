<?php

namespace Culturama\src\Presentation\Controller;

use Culturama\src\Domain\Model\User;
use Culturama\src\Infrastructure\Repository\UserPdoRepository;
use Culturama\src\Presentation\Controller\Controller;
use DateTimeImmutable;
use Exception;

class UserController implements Controller
{

    public function __construct(private UserPdoRepository $userPdoRepository)
    {

    }

    /**
     * @throws Exception
     */
    public function index(): void
    {
        $users = $this->userPdoRepository->index();
        require_once __DIR__ . '/../../../views/index.php';
    }

    /**
     * @param string $action
     * @param ?User $user
     * @return void
     */
    private
    function loadForm(string $action, ?User $user): void
    {
        if (!in_array($action, ['store', 'update'],true)) {
            header('Location: /');
            exit();
        }
        require_once __DIR__ . '/../../../views/form.php';
    }

    public
    function store(): void
    {
        if ($_POST['store']) {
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
                    if ($this->userPdoRepository->insert($user)) {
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

        $this->loadForm('store', null);
    }

    /**
     * @throws Exception
     */
    public
    function update(): void
    {
        if ($_POST['id'] === null || !filter_input($_POST['id'], FILTER_VALIDATE_INT)) {
            header('Location:/?sucesso=false');
            exit();
        }
        $user = $this->userPdoRepository->findById($_POST['id']);
        if ($_POST['update']) {
            try {
                if (filter_input($_POST['age'], FILTER_VALIDATE_INT) && filter_input($_POST['email'], FILTER_VALIDATE_EMAIL) && filter_input($_POST['imageUrl'], FILTER_VALIDATE_URL)) {

                    $user->setName($_POST['name']);
                    $user->setAge($_POST['age']);
                    $user->setEmail($_POST['email']);
                    $user->setPhoneNumber($_POST['phoneNumber']);
                    $user->setImageUrl($_POST['imageUrl']);
                    $user->setGender($_POST['gender']);
                    $user->setMaritalStatus($_POST['marital_status']);
                    $user->setState($_POST['state']);
                    $user->setCity($_POST['city']);

                    if ($this->userPdoRepository->update($user)) {
                        header('Location: /?sucesso=true');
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
        $this->loadForm('update', $user);
    }

    public
    function destroy(): void
    {
        if ($_POST['id'] === null) {
            header('Location: /?sucesso=false');
        }
        try {
            $this->userPdoRepository->delete($_POST['id']);
            header('Location: /?sucesso=true');
        } catch (Exception $e) {
            $message = $e->getMessage();
            header("Location: /?erro=$message");
        }
    }
}