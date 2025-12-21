<?php


namespace Google\Service\CloudBuild;

class ListGitLabRepositoriesResponse extends \Google\Collection
{
  protected $collection_key = 'gitlabRepositories';
  protected $gitlabRepositoriesType = GitLabRepository::class;
  protected $gitlabRepositoriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setGitlabRepositories($gitlabRepositories)
  {
    $this->gitlabRepositories = $gitlabRepositories;
  }
  
  public function getGitlabRepositories()
  {
    return $this->gitlabRepositories;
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


class_alias(ListGitLabRepositoriesResponse::class, 'Google_Service_CloudBuild_ListGitLabRepositoriesResponse');
