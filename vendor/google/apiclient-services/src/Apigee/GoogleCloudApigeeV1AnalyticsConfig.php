<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1AnalyticsConfig extends \Google\Model
{
  
  public const STATE_ADDON_STATE_UNSPECIFIED = 'ADDON_STATE_UNSPECIFIED';
  
  public const STATE_ENABLING = 'ENABLING';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLING = 'DISABLING';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public $enabled;
  
  public $expireTimeMillis;
  
  public $state;
  
  public $updateTime;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setExpireTimeMillis($expireTimeMillis)
  {
    $this->expireTimeMillis = $expireTimeMillis;
  }
  
  public function getExpireTimeMillis()
  {
    return $this->expireTimeMillis;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudApigeeV1AnalyticsConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AnalyticsConfig');
