<?php


namespace Google\Service\DisplayVideo;

class FloodlightActivity extends \Google\Collection
{
  
  public const SERVING_STATUS_FLOODLIGHT_ACTIVITY_SERVING_STATUS_UNSPECIFIED = 'FLOODLIGHT_ACTIVITY_SERVING_STATUS_UNSPECIFIED';
  
  public const SERVING_STATUS_FLOODLIGHT_ACTIVITY_SERVING_STATUS_ENABLED = 'FLOODLIGHT_ACTIVITY_SERVING_STATUS_ENABLED';
  
  public const SERVING_STATUS_FLOODLIGHT_ACTIVITY_SERVING_STATUS_DISABLED = 'FLOODLIGHT_ACTIVITY_SERVING_STATUS_DISABLED';
  protected $collection_key = 'remarketingConfigs';
  
  public $advertiserIds;
  
  public $displayName;
  
  public $floodlightActivityId;
  
  public $floodlightGroupId;
  
  public $name;
  protected $remarketingConfigsType = RemarketingConfig::class;
  protected $remarketingConfigsDataType = 'array';
  
  public $servingStatus;
  
  public $sslRequired;

  
  public function setAdvertiserIds($advertiserIds)
  {
    $this->advertiserIds = $advertiserIds;
  }
  
  public function getAdvertiserIds()
  {
    return $this->advertiserIds;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFloodlightActivityId($floodlightActivityId)
  {
    $this->floodlightActivityId = $floodlightActivityId;
  }
  
  public function getFloodlightActivityId()
  {
    return $this->floodlightActivityId;
  }
  
  public function setFloodlightGroupId($floodlightGroupId)
  {
    $this->floodlightGroupId = $floodlightGroupId;
  }
  
  public function getFloodlightGroupId()
  {
    return $this->floodlightGroupId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRemarketingConfigs($remarketingConfigs)
  {
    $this->remarketingConfigs = $remarketingConfigs;
  }
  
  public function getRemarketingConfigs()
  {
    return $this->remarketingConfigs;
  }
  
  public function setServingStatus($servingStatus)
  {
    $this->servingStatus = $servingStatus;
  }
  
  public function getServingStatus()
  {
    return $this->servingStatus;
  }
  
  public function setSslRequired($sslRequired)
  {
    $this->sslRequired = $sslRequired;
  }
  
  public function getSslRequired()
  {
    return $this->sslRequired;
  }
}


class_alias(FloodlightActivity::class, 'Google_Service_DisplayVideo_FloodlightActivity');
