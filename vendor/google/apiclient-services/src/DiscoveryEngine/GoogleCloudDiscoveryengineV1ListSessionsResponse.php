<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListSessionsResponse extends \Google\Collection
{
  protected $collection_key = 'sessions';
  
  public $nextPageToken;
  protected $sessionsType = GoogleCloudDiscoveryengineV1Session::class;
  protected $sessionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSessions($sessions)
  {
    $this->sessions = $sessions;
  }
  
  public function getSessions()
  {
    return $this->sessions;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ListSessionsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListSessionsResponse');
