<?php


namespace Google\Service\ServiceManagement;

class Diagnostic extends \Google\Model
{
  
  public const KIND_WARNING = 'WARNING';
  
  public const KIND_ERROR = 'ERROR';
  
  public $kind;
  
  public $location;
  
  public $message;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(Diagnostic::class, 'Google_Service_ServiceManagement_Diagnostic');
