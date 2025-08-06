<?php

use Catalogo\Control\Page;
use Catalogo\Control\Action;
use Catalogo\Widgets\Form\Form;
use Catalogo\Widgets\Form\Entry;
use Catalogo\Widgets\Form\Combo;
use Catalogo\Widgets\Container\VBox;
use Catalogo\Widgets\Container\HBox;
use Catalogo\Widgets\Datagrid\Datagrid;
use Catalogo\Widgets\Datagrid\DatagridColumn;

use Catalogo\Database\Transaction;

use Catalogo\Traits\DeleteTrait;
use Catalogo\Traits\ReloadTrait;
use Catalogo\Traits\SaveTrait;
use Catalogo\Traits\EditTrait;

use Catalogo\Widgets\Wrapper\DatagridWrapper;
use Catalogo\Widgets\Wrapper\FormWrapper;
use Catalogo\Widgets\Container\Panel;

/**
 * Cadastro de Acordo
 */
class AcordoFormList extends Page
{
    private $form;
    private $datagrid;
    private $loaded;
    private $connection;
    private $activeRecord;
    
    use EditTrait;
    use DeleteTrait;
    use ReloadTrait {
        onReload as onReloadTrait;
    }
    use SaveTrait {
        onSave as onSaveTrait;
    }
    
    /**
     * Construtor da página
     */
    public function __construct()
    {
        parent::__construct();

        $this->connection   = 'catalogo';
        $this->activeRecord = 'Apoio_Acordo';
        
        // instancia um formulário
        $this->form = new FormWrapper(new Form('form_acordo'));
        $this->form->setTitle('Cadastro Acordo de SLA');
        
        // cria os campos do formulário
        $id    = new Entry('id');
        $nome = new Entry('nome');
                
        $id->setEditable(FALSE);
                
        $this->form->addField('Código', $id, '10%');
        $this->form->addField('Descrição', $nome, '50%');

        $this->form->{'style'} = 'display: grid; grid-template-columns: 1fr 1fr; gap: 20px;';
        
        $this->form->addAction('Salvar', new Action(array($this, 'onSave')));
        $this->form->addAction('Limpar', new Action(array($this, 'onEdit')));
        
        // instancia a Datagrid
        $this->datagrid = new DatagridWrapper(new Datagrid);

        // instancia as colunas da Datagrid
        $id       = new DatagridColumn('id',     'Código', 'center', '10%');
        $nome     = new DatagridColumn('nome',   'Descrição',   'left', '50%');
       

        // adiciona as colunas à Datagrid
        $this->datagrid->addColumn($id);
        $this->datagrid->addColumn($nome);
        
        $this->datagrid->addAction( 'Editar',  new Action([$this, 'onEdit']),   'id', 'fa fa-edit');
        $this->datagrid->addAction( 'Excluir', new Action([$this, 'onDelete']), 'id', 'fa fa-trash');
        
        // monta a página através de uma tabela
        $box = new VBox;
        $box->style = 'display:block';
        $box->add($this->form);
        $box->add($this->datagrid);
        
        parent::add($box);
    }
    
    /**
     * Salva os dados
     */
    public function onSave()
    {
        $this->onSaveTrait();
        $this->onReload();
    }
    
    /**
     * Carrega os dados
     */
    public function onReload()
    {
        $this->onReloadTrait();   
        $this->loaded = true;
    }

    /**
     * exibe a página
     */
    public function show()
    {
        // se a listagem ainda não foi carregada
        if (!$this->loaded)
        {
            $this->onReload();
        }
        parent::show();
    }
}
