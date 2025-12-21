<?php


namespace Google\Service\PlayGrouping;

class VerifyTokenRequest extends \Google\Model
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


class_alias(VerifyTokenRequest::class, 'Google_Service_PlayGrouping_VerifyTokenRequest');
