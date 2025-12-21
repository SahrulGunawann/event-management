<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2betaPurgeUserEventsResponse extends \Google\Model
{
  
  public $purgedEventsCount;

  
  public function setPurgedEventsCount($purgedEventsCount)
  {
    $this->purgedEventsCount = $purgedEventsCount;
  }
  
  public function getPurgedEventsCount()
  {
    return $this->purgedEventsCount;
  }
}


class_alias(GoogleCloudRetailV2betaPurgeUserEventsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2betaPurgeUserEventsResponse');
