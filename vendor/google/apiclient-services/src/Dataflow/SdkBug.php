<?php


namespace Google\Service\Dataflow;

class SdkBug extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_NOTICE = 'NOTICE';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_SEVERE = 'SEVERE';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_GENERAL = 'GENERAL';
  
  public const TYPE_PERFORMANCE = 'PERFORMANCE';
  
  public const TYPE_DATALOSS = 'DATALOSS';
  
  public $severity;
  
  public $type;
  
  public $uri;

  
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
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(SdkBug::class, 'Google_Service_Dataflow_SdkBug');
