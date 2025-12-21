<?php


namespace Google\Service\Logging;

class AppHubWorkload extends \Google\Model
{
  
  public $criticalityType;
  
  public $environmentType;
  
  public $id;

  
  public function setCriticalityType($criticalityType)
  {
    $this->criticalityType = $criticalityType;
  }
  
  public function getCriticalityType()
  {
    return $this->criticalityType;
  }
  
  public function setEnvironmentType($environmentType)
  {
    $this->environmentType = $environmentType;
  }
  
  public function getEnvironmentType()
  {
    return $this->environmentType;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(AppHubWorkload::class, 'Google_Service_Logging_AppHubWorkload');
