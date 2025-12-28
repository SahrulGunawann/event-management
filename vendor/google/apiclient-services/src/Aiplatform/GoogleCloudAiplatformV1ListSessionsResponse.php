<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListSessionsResponse extends \Google\Collection
{
  protected $collection_key = 'sessions';
  
  public $nextPageToken;
  protected $sessionsType = GoogleCloudAiplatformV1Session::class;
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


class_alias(GoogleCloudAiplatformV1ListSessionsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListSessionsResponse');
