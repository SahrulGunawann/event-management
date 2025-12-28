<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListDebugSessionsResponse extends \Google\Collection
{
  protected $collection_key = 'sessions';
  
  public $nextPageToken;
  protected $sessionsType = GoogleCloudApigeeV1Session::class;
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


class_alias(GoogleCloudApigeeV1ListDebugSessionsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListDebugSessionsResponse');
