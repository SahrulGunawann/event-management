<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaImportUserEventsRequestInlineSource extends \Google\Collection
{
  protected $collection_key = 'userEvents';
  protected $userEventsType = GoogleCloudDiscoveryengineV1betaUserEvent::class;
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


class_alias(GoogleCloudDiscoveryengineV1betaImportUserEventsRequestInlineSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaImportUserEventsRequestInlineSource');
