<?php


namespace Google\Service\RealTimeBidding;

class AddTargetedAppsRequest extends \Google\Collection
{
  
  public const TARGETING_MODE_TARGETING_MODE_UNSPECIFIED = 'TARGETING_MODE_UNSPECIFIED';
  
  public const TARGETING_MODE_INCLUSIVE = 'INCLUSIVE';
  
  public const TARGETING_MODE_EXCLUSIVE = 'EXCLUSIVE';
  protected $collection_key = 'appIds';
  
  public $appIds;
  
  public $targetingMode;

  
  public function setAppIds($appIds)
  {
    $this->appIds = $appIds;
  }
  
  public function getAppIds()
  {
    return $this->appIds;
  }
  
  public function setTargetingMode($targetingMode)
  {
    $this->targetingMode = $targetingMode;
  }
  
  public function getTargetingMode()
  {
    return $this->targetingMode;
  }
}


class_alias(AddTargetedAppsRequest::class, 'Google_Service_RealTimeBidding_AddTargetedAppsRequest');
