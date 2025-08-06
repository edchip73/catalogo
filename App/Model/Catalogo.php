<?php
use Catalogo\Database\Record;

class Catalogo extends Record
{
    const TABLENAME = 'catalogo';

//Apoio_Sistema
    private $apoio_sistema;
            public function get_apoio_sistema()
            {
                if (empty($this->apoio_sistema)) {
                    $this->apoio_sistema = new Apoio_Sistema($this->id);
                }

                return $this->apoio_sistema;
            }
            public function get_nome_apoio_sistema()
            {
                if (empty($this->apoio_sistema)) {
                    $this->apoio_sistema = new Apoio_Sistema($this->id);
                }

                return $this->apoio_sistema->nome;
            }
//Apoio_Categoria
    private $apoio_categoria;
    public function get_apoio_categoria()
            {
                if (empty($this->apoio_categoria)) {
                    $this->apoio_categoria = new Apoio_Categoria($this->id);
                }

                return $this->apoio_categoria;
            }
            public function get_nome_apoio_categoria()
            {
                if (empty($this->apoio_categoria)) {
                    $this->apoio_categoria = new Apoio_Categoria($this->id);
                }

                return $this->apoio_categoria->nome;
            }
//Apoio_Subcategoria
            private $apoio_subcategoria;
            public function get_apoio_subcategoria()
            {
                if (empty($this->apoio_subcategoria)) {
                    $this->apoio_subcategoria = new Apoio_Subcategoria($this->id);
                }

                return $this->apoio_subcategoria;
            }
            public function get_nome_apoio_subcategoria()
            {
                if (empty($this->apoio_subcategoria)) {
                    $this->apoio_subcategoria = new Apoio_Subcategoria($this->id);
                }

                return $this->apoio_subcategoria->nome;
            }
//Apoio_Item
            private $apoio_item;
            public function get_apoio_item()
            {
                if (empty($this->apoio_item)) {
                    $this->apoio_item = new Apoio_Item($this->id);
                }

                return $this->apoio_item;
            }
            public function get_nome_apoio_item()
            {
                if (empty($this->apoio_item)) {
                    $this->apoio_item = new Apoio_Item($this->id);
                }

                return $this->apoio_item->nome;
            }
//Apoio_Nivel
            private $apoio_nivel;
             public function get_apoio_nivel()
            {
                if (empty($this->apoio_nivel)) {
                    $this->apoio_nivel = new Apoio_Nivel($this->id);
                }

                return $this->apoio_nivel;
            }
            public function get_nome_apoio_nivel()
            {
                if (empty($this->apoio_nivel)) {
                    $this->apoio_nivel = new Apoio_Nivel($this->id);
                }

                return $this->apoio_nivel->nome;
            }
//Apoio_Prioridade 
            private $apoio_prioridade;
            public function get_apoio_prioridade()
            {
                if (empty($this->apoio_prioridade)) {
                    $this->apoio_prioridade = new Apoio_Prioridade($this->id);
                }

                return $this->apoio_prioridade;
            }
            public function get_nome_apoio_prioridade()
            {
                if (empty($this->apoio_prioridade)) {
                    $this->apoio_prioridade = new Apoio_Prioridade($this->id);
                }

                return $this->apoio_prioridade->nome;
            }
//Apoio_Acordo 
            private $apoio_acordo;
             public function get_apoio_acordo()
            {
                if (empty($this->apoio_acordo)) {
                    $this->apoio_acordo = new Apoio_Acordo($this->id);
                }

                return $this->apoio_acordo;
            }
            public function get_nome_apoio_acordo()
            {
                if (empty($this->apoio_acordo)) {
                    $this->apoio_acordo = new Apoio_Acordo($this->id);
                }

                return $this->apoio_acordo->nome;
            }
//Apoio_Disponibiliza 
            private $apoio_disponibiliza;
            public function get_apoio_disponibiliza()
            {
                if (empty($this->apoio_disponibiliza)) {
                    $this->apoio_disponibiliza = new Apoio_Disponibiliza($this->id);
                }

                return $this->apoio_disponibiliza;
            }    
            public function get_nome_apoio_disponibiliza()
            {
                if (empty($this->apoio_disponibiliza)) {
                    $this->apoio_disponibiliza = new Apoio_Disponibiliza($this->id);
                }

                return $this->apoio_disponibiliza->nome;
            }    
//Apoio_Valor  
            private $apoio_valor;
            public function get_apoio_valor()
            {
                if (empty($this->apoio_valor)) {
                    $this->apoio_valor = new Apoio_Valor($this->id);
                }

                return $this->apoio_valor;
            }            
            public function get_nome_apoio_valor()
            {
                if (empty($this->apoio_valor)) {
                    $this->apoio_valor = new Apoio_Valor($this->id);
                }

                return $this->apoio_valor->nome;
            }            
            
}
