<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaPurgeUserEventsResponse extends \Google\Model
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


class_alias(GoogleCloudRetailV2alphaPurgeUserEventsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaPurgeUserEventsResponse');
