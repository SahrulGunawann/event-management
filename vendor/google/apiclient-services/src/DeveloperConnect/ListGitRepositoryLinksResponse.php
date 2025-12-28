<?php


namespace Google\Service\DeveloperConnect;

class ListGitRepositoryLinksResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $gitRepositoryLinksType = GitRepositoryLink::class;
  protected $gitRepositoryLinksDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setGitRepositoryLinks($gitRepositoryLinks)
  {
    $this->gitRepositoryLinks = $gitRepositoryLinks;
  }
  
  public function getGitRepositoryLinks()
  {
    return $this->gitRepositoryLinks;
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


class_alias(ListGitRepositoryLinksResponse::class, 'Google_Service_DeveloperConnect_ListGitRepositoryLinksResponse');
