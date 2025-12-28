<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2betaRejoinUserEventsResponse extends \Google\Model
{
  
  public $rejoinedUserEventsCount;

  
  public function setRejoinedUserEventsCount($rejoinedUserEventsCount)
  {
    $this->rejoinedUserEventsCount = $rejoinedUserEventsCount;
  }
  
  public function getRejoinedUserEventsCount()
  {
    return $this->rejoinedUserEventsCount;
  }
}


class_alias(GoogleCloudRetailV2betaRejoinUserEventsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2betaRejoinUserEventsResponse');
