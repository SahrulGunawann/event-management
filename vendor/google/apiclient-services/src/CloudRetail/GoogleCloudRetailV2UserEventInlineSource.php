<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2UserEventInlineSource extends \Google\Collection
{
  protected $collection_key = 'userEvents';
  protected $userEventsType = GoogleCloudRetailV2UserEvent::class;
  protected $userEventsDataType = 'array';

  
  public function setUserEvents($userEvents)
  {
    $this->userEvents = $userEvents;
  }
  
  public function getUserEvents()
  {
    return $this->userEvents;
  }
}


class_alias(GoogleCloudRetailV2UserEventInlineSource::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2UserEventInlineSource');
