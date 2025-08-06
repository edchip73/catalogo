<?php
use Catalogo\Control\Page;
use Catalogo\Control\Action;
use Catalogo\Widgets\Form\Form;
use Catalogo\Widgets\Form\Entry;
use Catalogo\Widgets\Form\Combo;
use Catalogo\Widgets\Container\VBox;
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
 * Cadastro Catalogo
 */
class CatalogoFormList extends Page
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
        $this->activeRecord = 'Catalogo';
        
        // instancia um formulário
        $this->form = new FormWrapper(new Form('form_catalogo'));
        $this->form->setTitle('Catálogo de Serviços - Central de TI Revemar');
        
        // cria os campos do formulário
        $id            = new Entry('id');
        $descricao     = new Entry('descricao');
        $utiliza       = new Entry('utiliza');
        $sistema       = new Combo('sistema');
        $categoria     = new Combo('categoria');
        $subcategoria  = new Combo('subcategoria');
        $item          = new Combo('item');
        $nivel         = new Combo('nivel');
        $prioridade    = new Combo('prioridade');
        $detalhamento  = new Entry('detalhamento');
                       
        $id->setEditable(FALSE);
        
      /*
      * Trecho Implementado: chamada dos objetos
      */
//Apoio_Sistema      
        Transaction::open('catalogo');
                $apoio_sistemas = Apoio_Sistema::all();
                $items = array();
                foreach ($apoio_sistemas as $obj_apoio_sistema)
                {
                    $items[$obj_apoio_sistema->id] = $obj_apoio_sistema->nome;
                }
        Transaction::close();
                $sistema->addItems($items);
               
//Apoio_Categoria        
        Transaction::open('catalogo');
                $apoio_categorias= Apoio_Categoria::all();
                $items = array();
                foreach ($apoio_categorias as $obj_apoio_categoria)
                {
                    $items[$obj_apoio_categoria->id] = $obj_apoio_categoria->nome;
                }
        Transaction::close();
                $categoria->addItems($items);
        
//Apoio_Subcategoria        
        Transaction::open('catalogo');
                $apoio_subcategorias= Apoio_Subcategoria::all();
                $items = array();
                foreach ($apoio_subcategorias as $obj_apoio_subcategoria)
                {
                    $items[$obj_apoio_subcategoria->id] = $obj_apoio_subcategoria->nome;
                }
        Transaction::close();
                $subcategoria->addItems($items);

//Apoio_Item                
        Transaction::open('catalogo');
                $apoio_itens= Apoio_Item::all();
                $items = array();
                foreach ($apoio_itens as $obj_apoio_item)
                {
                    $items[$obj_apoio_item->id] = $obj_apoio_item->nome;
                }
        Transaction::close();
                $item->addItems($items);

//Apoio_Nivel                
        Transaction::open('catalogo');
                $apoio_niveis= Apoio_Nivel::all();
                $items = array();
                foreach ($apoio_niveis as $obj_apoio_nivel)
                {
                    $items[$obj_apoio_nivel->id] = $obj_apoio_nivel->nome;
                }
        Transaction::close();
                $nivel->addItems($items);       

//Apoio_Prioridade                
        Transaction::open('catalogo');
                $apoio_prioridades= Apoio_Prioridade::all();
                $items = array();
                foreach ($apoio_prioridades as $obj_apoio_prioridade)
                {
                    $items[$obj_apoio_prioridade->id] = $obj_apoio_prioridade->nome;
                }
        Transaction::close();
                $prioridade->addItems($items); 

//Montagem do Formulário                
        $this->form->addField('Código', $id, '10%');
        $this->form->addField('Descrição', $descricao, '70%');
        $this->form->addField('Utilizadores', $utiliza, '70%');
        $this->form->addField('Sistema', $sistema, '70%');
        $this->form->addField('Categoria', $categoria, '70%');
        $this->form->addField('Subcategoria', $subcategoria, '70%');
        $this->form->addField('Item', $item, '70%');
        $this->form->addField('Nível', $nivel, '70%');
        $this->form->addField('Prioridade', $prioridade, '70%');
        $this->form->addField('Detalhamento', $detalhamento, '70%');
                      
        $this->form->addAction('Salvar', new Action(array($this, 'onSave')));
        $this->form->addAction('Limpar', new Action(array($this, 'onEdit')));
                
        // instancia a Datagrid
        $this->datagrid = new DatagridWrapper(new Datagrid);

        // instancia as colunas da Datagrid
        $id            = new DatagridColumn('id',           'Código',          'center', '10%');
        $descricao     = new DatagridColumn('descricao',    'Descricao',       'left',   '70%');
        $utiliza       = new DatagridColumn('utiliza',      'Utilizadores',    'left',   '70%');
        $sistema       = new DatagridColumn('nome_apoio_sistema',      'Sistema',         'left',   '70%');
        $categoria     = new DatagridColumn('nome_apoio_categoria',    'Categoria',       'left',   '70%');
        $subcategoria  = new DatagridColumn('nome_apoio_subcategoria', 'Subcategoria',    'left',   '70%');
        $item          = new DatagridColumn('nome_apoio_item',         'Item',            'left',   '70%');
        $nivel         = new DatagridColumn('nome_apoio_nivel',        'Nível',           'left',   '70%');
        $prioridade    = new DatagridColumn('nome_apoio_prioridade',   'Prioridade',      'left',   '70%');
        $detalhamento  = new DatagridColumn('detalhamento', 'Detalhamento',    'left',   '70%');
       
        // adiciona as colunas à Datagrid
        $this->datagrid->addColumn($id);
        $this->datagrid->addColumn($descricao);
        $this->datagrid->addColumn($utiliza);
        $this->datagrid->addColumn($sistema);
        $this->datagrid->addColumn($categoria);
        $this->datagrid->addColumn($subcategoria);
        $this->datagrid->addColumn($item);
        $this->datagrid->addColumn($nivel);
        $this->datagrid->addColumn($prioridade);
        $this->datagrid->addColumn($detalhamento);
               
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
