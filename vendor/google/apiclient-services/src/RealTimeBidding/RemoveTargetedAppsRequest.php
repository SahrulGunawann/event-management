<?php


namespace Google\Service\RealTimeBidding;

class RemoveTargetedAppsRequest extends \Google\Collection
{
  protected $collection_key = 'appIds';
  
  public $appIds;

  
  public function setAppIds($appIds)
  {
    $this->appIds = $appIds;
  }
  
  public function getAppIds()
  {
    return $this->appIds;
  }
}


class_alias(RemoveTargetedAppsRequest::class, 'Google_Service_RealTimeBidding_RemoveTargetedAppsRequest');
