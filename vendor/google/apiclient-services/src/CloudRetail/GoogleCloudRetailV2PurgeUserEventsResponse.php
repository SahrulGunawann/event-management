<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2PurgeUserEventsResponse extends \Google\Model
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


class_alias(GoogleCloudRetailV2PurgeUserEventsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2PurgeUserEventsResponse');
