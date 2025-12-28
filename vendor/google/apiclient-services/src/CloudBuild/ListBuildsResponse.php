<?php


namespace Google\Service\CloudBuild;

class ListBuildsResponse extends \Google\Collection
{
  protected $collection_key = 'builds';
  protected $buildsType = Build::class;
  protected $buildsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListBuildsResponse::class, 'Google_Service_CloudBuild_ListBuildsResponse');
