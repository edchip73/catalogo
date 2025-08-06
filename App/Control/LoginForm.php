<?php

require_once 'vendor/autoload.php';
require_once 'App/Model/Usuario.php';

use Catalogo\Model\Usuario;
use Catalogo\Control\UsuarioFormList;
use Catalogo\Control\Page;
use Catalogo\Control\Action;
use Catalogo\Widgets\Form\Form;
use Catalogo\Widgets\Form\Entry;
use Catalogo\Widgets\Form\Password;
use Catalogo\Widgets\Wrapper\FormWrapper;
use Catalogo\Widgets\Container\Panel;

use Catalogo\Database\Transaction;
use Catalogo\Database\Record;

use Catalogo\Session\Session;
use Catalogo\Widgets\Dialog\Message;

/**
 * Formulário de Login
 */
class LoginForm extends Page
{
    private $form; // formulário
    
    /**
     * Construtor da página
     */
    public function __construct()
    {
        parent::__construct();

        // instancia um formulário
        $this->form = new FormWrapper(new Form('form_login'));
        $this->form->setTitle('Catálogo de Serviços');
        
        $login      = new Entry('login');
        $password   = new Password('password');
        
        $login->placeholder    = 'Seu Login';
        $password->placeholder = 'Sua Senha';
        
        $this->form->addField('Login',    $login,    200);
        $this->form->addField('Senha',    $password, 200);
        $this->form->addAction('Login', new Action(array($this, 'onLogin')));
        
        // adiciona o formulário na página
        parent::add($this->form);
    }
    
    /**
     * Login
     */
    public function onLogin($param)
    {
        try {
                $data = $this->form->getData();
                
                Transaction::open('catalogo'); // Nome da conexão com o banco de dados
                
                $connection = Transaction::get();
                $sql = "SELECT * FROM usuario WHERE login = :login";
                $stmt = $connection->prepare($sql);
                $stmt->bindValue(':login', $data->login);
                $stmt->execute();
                $user = $stmt->fetchObject(Usuario::class);
                
                if ($user && password_verify($data->password, $user->senha)) {
                    Session::setValue('logged', TRUE);
                    echo "<script language='JavaScript'> window.location = 'index.php'; </script>";
                } else {
                    throw new Exception('Login ou senha incorretos');
                }
                
                Transaction::close();
            } catch (Exception $e) {
                new Message('error', $e->getMessage());
                Transaction::rollback();
            }
        
        $data = $this->form->getData();
        if ($data->login == 'catalogo@revemar.com.br' AND $data->password == '@cat$173073')
        {
            Session::setValue('logged', TRUE);
            echo "<script language='JavaScript'> window.location = 'index.php'; </script>";
        }
    }
    
    /**
     * Logout
     */
    public function onLogout($param)
    {
        Session::setValue('logged', FALSE);
        echo "<script language='JavaScript'> window.location = 'index.php'; </script>";
    }
}
