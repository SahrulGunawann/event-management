<?php


namespace Google\Service\FirebaseAppHosting;

class ListBuildsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $buildsType = Build::class;
  protected $buildsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBuilds($builds)
  {
    $this->builds = $builds;
  }
  
  public function getBuilds()
  {
    return $this->builds;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListBuildsResponse::class, 'Google_Service_FirebaseAppHosting_ListBuildsResponse');
