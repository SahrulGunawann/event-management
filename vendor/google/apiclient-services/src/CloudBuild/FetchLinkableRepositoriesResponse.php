<?php


namespace Google\Service\CloudBuild;

class FetchLinkableRepositoriesResponse extends \Google\Collection
{
  protected $collection_key = 'repositories';
  
  public $nextPageToken;
  protected $repositoriesType = Repository::class;
  protected $repositoriesDataType = 'array';

  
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
}


class_alias(FetchLinkableRepositoriesResponse::class, 'Google_Service_CloudBuild_FetchLinkableRepositoriesResponse');
