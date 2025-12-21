<?php


namespace Google\Service\PlayIntegrity;

class AppAccessRiskVerdict extends \Google\Collection
{
  protected $collection_key = 'appsDetected';
  
  public $appsDetected;

  
  public function setAppsDetected($appsDetected)
  {
    $this->appsDetected = $appsDetected;
  }
  
  public function getAppsDetected()
  {
    return $this->appsDetected;
  }
}


class_alias(AppAccessRiskVerdict::class, 'Google_Service_PlayIntegrity_AppAccessRiskVerdict');
