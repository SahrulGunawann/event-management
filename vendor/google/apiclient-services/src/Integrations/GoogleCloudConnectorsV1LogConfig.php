<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1LogConfig extends \Google\Model
{
  
  public const LEVEL_LOG_LEVEL_UNSPECIFIED = 'LOG_LEVEL_UNSPECIFIED';
  
  public const LEVEL_ERROR = 'ERROR';
  
  public const LEVEL_INFO = 'INFO';
  
  public const LEVEL_DEBUG = 'DEBUG';
  
  public $enabled;
  
  public $level;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
}


class_alias(GoogleCloudConnectorsV1LogConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1LogConfig');
