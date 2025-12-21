<?php


namespace Google\Service\DeveloperConnect;

class FetchLinkableGitRepositoriesResponse extends \Google\Collection
{
  protected $collection_key = 'linkableGitRepositories';
  protected $linkableGitRepositoriesType = LinkableGitRepository::class;
  protected $linkableGitRepositoriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setLinkableGitRepositories($linkableGitRepositories)
  {
    $this->linkableGitRepositories = $linkableGitRepositories;
  }
  
  public function getLinkableGitRepositories()
  {
    return $this->linkableGitRepositories;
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


class_alias(FetchLinkableGitRepositoriesResponse::class, 'Google_Service_DeveloperConnect_FetchLinkableGitRepositoriesResponse');
