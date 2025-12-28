<?php


namespace Google\Service\CloudBuild;

class BatchCreateGitLabConnectedRepositoriesResponse extends \Google\Collection
{
  protected $collection_key = 'gitlabConnectedRepositories';
  protected $gitlabConnectedRepositoriesType = GitLabConnectedRepository::class;
  protected $gitlabConnectedRepositoriesDataType = 'array';

  
  public function setGitlabConnectedRepositories($gitlabConnectedRepositories)
  {
    $this->gitlabConnectedRepositories = $gitlabConnectedRepositories;
  }
  
  public function getGitlabConnectedRepositories()
  {
    return $this->gitlabConnectedRepositories;
  }
}


class_alias(BatchCreateGitLabConnectedRepositoriesResponse::class, 'Google_Service_CloudBuild_BatchCreateGitLabConnectedRepositoriesResponse');
