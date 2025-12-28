<?php


namespace Google\Service\CloudBuild;

class ListRepositoriesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $repositoriesType = Repository::class;
  protected $repositoriesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRepositories($repositories)
  {
    $this->repositories = $repositories;
  }
  
  public function getRepositories()
  {
    return $this->repositories;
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


class_alias(ListRepositoriesResponse::class, 'Google_Service_CloudBuild_ListRepositoriesResponse');
