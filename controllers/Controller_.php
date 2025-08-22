<?php
defined('APP') or die();
//Modifica il nome del componente (Courses)
require_once "models/Model_.php";

//Modifica il nome della classe
class Controller_
{
  public $view;
  public $model;

  public function __construct()
  {
    $this->view = ''; //Inserisci il nome del componente
    $this->model = new Model(); //Modifica il nome del costruttore
  }

  //Visualizza la view richiamandola assieme al template
  //Può accettare dei messaggi per la msgbox
  public function display($msg = null, $status = null)
  {
    //variabili di input e output per la view
    //$table = $this->print();
    include("views/template_.php");
  }

  //Salva i dati dalle proprietà del modello al databade
  public function register()
  {
    $var = $_POST['var'] ?? '';
    if (empty($var)) {
      $this->display("Valore non assegnato", "warning");
      return;
    }
    if ($this->model->check()) { //Eventuale ricerca dei duplicati
      $this->display("Valore già presente", "warning");
      return;
    }
    //Assegnamento dei valori alle proprietà del modello
    $this->model->$var = $var; //modifica il nome del parametro e della proprietà (title)
    if (!$this->model->store())
      $this->display("Errore nella registrazione", "warning");
    else
      $this->display();
  }

  //Cancella il record corrispondente all'id
  public function erase()
  {
    $id = $_POST['id'] ?? '';
    if (empty($id)) {
      $this->display("Id non assegnato", "warning");
      return;
    }
    if (!$this->model->delete())
      $this->display("Errore nella cancellazione", "warning");
    else
      $this->display();
  }

  //Carica i dati dal DB alle proprietà del modello
  public function edit()
  {    
    $id = $_POST['id'] ?? '';
    if (empty($id)) {
      $this->display("Id non assegnato", "warning");
      return;
    }
    $this->model->load($id);
    $this->display();
  }

  //Stampa una tabella
  private function print()
  {
    $pt = new prinTable($this->model->dir());
    $pt->setKeys(['id', 'nome']); //Modifica le chiavi
    return $pt->render();
  }

}
