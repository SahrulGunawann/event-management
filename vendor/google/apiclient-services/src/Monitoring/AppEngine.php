<?php


namespace Google\Service\Monitoring;

class AppEngine extends \Google\Model
{
  
  public $moduleId;

  
  public function setModuleId($moduleId)
  {
    $this->moduleId = $moduleId;
  }
  
  public function getModuleId()
  {
    return $this->moduleId;
  }
}


class_alias(AppEngine::class, 'Google_Service_Monitoring_AppEngine');
