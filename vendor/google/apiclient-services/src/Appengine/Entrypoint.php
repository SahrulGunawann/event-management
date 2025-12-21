<?php


namespace Google\Service\Appengine;

class Entrypoint extends \Google\Model
{
  
  public $shell;

  
  public function setShell($shell)
  {
    $this->shell = $shell;
  }
  
  public function getShell()
  {
    return $this->shell;
  }
}


class_alias(Entrypoint::class, 'Google_Service_Appengine_Entrypoint');
