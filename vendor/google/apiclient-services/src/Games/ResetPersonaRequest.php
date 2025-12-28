<?php


namespace Google\Service\Games;

class ResetPersonaRequest extends \Google\Model
{
  
  public $persona;

  
  public function setPersona($persona)
  {
    $this->persona = $persona;
  }
  
  public function getPersona()
  {
    return $this->persona;
  }
}


class_alias(ResetPersonaRequest::class, 'Google_Service_Games_ResetPersonaRequest');
