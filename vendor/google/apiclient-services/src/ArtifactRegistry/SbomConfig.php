<?php


namespace Google\Service\ArtifactRegistry;

class SbomConfig extends \Google\Model
{
  
  public $enablementConfig;
  
  public $lastEnableTime;

  
  public function setEnablementConfig($enablementConfig)
  {
    $this->enablementConfig = $enablementConfig;
  }
  
  public function getEnablementConfig()
  {
    return $this->enablementConfig;
  }
  
  public function setLastEnableTime($lastEnableTime)
  {
    $this->lastEnableTime = $lastEnableTime;
  }
  
  public function getLastEnableTime()
  {
    return $this->lastEnableTime;
  }
}


class_alias(SbomConfig::class, 'Google_Service_ArtifactRegistry_SbomConfig');
