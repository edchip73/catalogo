<?php

use Catalogo\Control\Page;
use Catalogo\Widgets\Dialog\Message;
use Catalogo\Database\Transaction;
use Catalogo\Widgets\Container\Panel;

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Relatório de Catalogo
 */
class CatalogoReport extends Page
{
    /**
     * método construtor
     */
    public function __construct()
    {
        parent::__construct();

        $loader = new \Twig\Loader\FilesystemLoader('App/Resources');
	    $twig = new \Twig\Environment($loader);

        // vetor de parâmetros para o template
        $replaces = array();
        
        try
        {
            // inicia transação com o banco 'catalogo'
            Transaction::open('catalogo');
            $replaces['catalogo'] = ViewCatalogo::all();
            Transaction::close(); // finaliza a transação
        }
        catch (Exception $e)
        {
            new Message('error', $e->getMessage());
            Transaction::rollback();
        }
        
        $content = $twig->render('catalogo_report.html', $replaces);
        
        //Chamada do PDF
        $options = new Options;
        $options->set('dpi', 128);
        
        $dompdf = new Dompdf('Catalogo_Fichas');
        $dompdf->loadHtml($content);
        $dompdf->setPaper('A4','portrait');
        $dompdf->render();

        $filename = 'tmp/Catálogo_Fichas.pdf';

        file_put_contents($filename, $dompdf->output());
        echo "<script> window.open('{$filename}')</script>";

        // cria um painél para conter o formulário
        $panel = new Panel('Relatório do Catalogo de Serviços');
        $panel->add($content);
        
        parent::add($panel);

        
    }
    
}