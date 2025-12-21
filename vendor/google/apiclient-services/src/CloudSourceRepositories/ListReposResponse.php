<?php


namespace Google\Service\CloudSourceRepositories;

class ListReposResponse extends \Google\Collection
{
  protected $collection_key = 'repos';
  
  public $nextPageToken;
  protected $reposType = Repo::class;
  protected $reposDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRepos($repos)
  {
    $this->repos = $repos;
  }
  
  public function getRepos()
  {
    return $this->repos;
  }
}


class_alias(ListReposResponse::class, 'Google_Service_CloudSourceRepositories_ListReposResponse');
