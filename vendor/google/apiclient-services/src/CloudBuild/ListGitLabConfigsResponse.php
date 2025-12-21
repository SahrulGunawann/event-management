<?php


namespace Google\Service\CloudBuild;

class ListGitLabConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'gitlabConfigs';
  protected $gitlabConfigsType = GitLabConfig::class;
  protected $gitlabConfigsDataType = 'array';
  
  public $nextPageToken;

  
  public function setGitlabConfigs($gitlabConfigs)
  {
    $this->gitlabConfigs = $gitlabConfigs;
  }
  
  public function getGitlabConfigs()
  {
    return $this->gitlabConfigs;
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


class_alias(ListGitLabConfigsResponse::class, 'Google_Service_CloudBuild_ListGitLabConfigsResponse');
