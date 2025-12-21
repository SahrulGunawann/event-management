<?php


namespace Google\Service\Fitness;

class ListSessionsResponse extends \Google\Collection
{
  protected $collection_key = 'session';
  protected $deletedSessionType = Session::class;
  protected $deletedSessionDataType = 'array';
  
  public $hasMoreData;
  
  public $nextPageToken;
  protected $sessionType = Session::class;
  protected $sessionDataType = 'array';

  
  public function setDeletedSession($deletedSession)
  {
    $this->deletedSession = $deletedSession;
  }
  
  public function getDeletedSession()
  {
    return $this->deletedSession;
  }
  
  public function setHasMoreData($hasMoreData)
  {
    $this->hasMoreData = $hasMoreData;
  }
  
  public function getHasMoreData()
  {
    return $this->hasMoreData;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSession($session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
}


class_alias(ListSessionsResponse::class, 'Google_Service_Fitness_ListSessionsResponse');
