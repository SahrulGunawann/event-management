<?php


namespace Google\Service\AIPlatformNotebooks;

class GetInstanceHealthResponse extends \Google\Model
{
  
  public $healthInfo = [];
  
  public $healthState;

  
  public function setHealthInfo($healthInfo)
  {
    $this->healthInfo = $healthInfo;
  }
  
  public function getHealthInfo()
  {
    return $this->healthInfo;
  }
  
  public function setHealthState($healthState)
  {
    $this->healthState = $healthState;
  }
  
  public function getHealthState()
  {
    return $this->healthState;
  }
}


class_alias(GetInstanceHealthResponse::class, 'Google_Service_AIPlatformNotebooks_GetInstanceHealthResponse');
