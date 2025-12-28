<?php


namespace Google\Service\Adsense;

class Alert extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_INFO = 'INFO';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_SEVERE = 'SEVERE';
  
  public $message;
  
  public $name;
  
  public $severity;
  
  public $type;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Alert::class, 'Google_Service_Adsense_Alert');
