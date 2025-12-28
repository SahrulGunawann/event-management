<?php


namespace Google\Service\CloudLifeSciences;

class FailedEvent extends \Google\Model
{
  
  public $cause;
  
  public $code;

  
  public function setCause($cause)
  {
    $this->cause = $cause;
  }
  
  public function getCause()
  {
    return $this->cause;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
}


class_alias(FailedEvent::class, 'Google_Service_CloudLifeSciences_FailedEvent');
