<?php


namespace Google\Service\Dataproc;

class ListSessionsResponse extends \Google\Collection
{
  protected $collection_key = 'sessions';
  
  public $nextPageToken;
  protected $sessionsType = Session::class;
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


class_alias(ListSessionsResponse::class, 'Google_Service_Dataproc_ListSessionsResponse');
