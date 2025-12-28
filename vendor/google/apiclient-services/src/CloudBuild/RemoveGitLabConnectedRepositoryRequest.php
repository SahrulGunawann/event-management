<?php


namespace Google\Service\CloudBuild;

class RemoveGitLabConnectedRepositoryRequest extends \Google\Model
{
  protected $connectedRepositoryType = GitLabRepositoryId::class;
  protected $connectedRepositoryDataType = '';

  
  public function setConnectedRepository(GitLabRepositoryId $connectedRepository)
  {
    $this->connectedRepository = $connectedRepository;
  }
  
  public function getConnectedRepository()
  {
    return $this->connectedRepository;
  }
}


class_alias(RemoveGitLabConnectedRepositoryRequest::class, 'Google_Service_CloudBuild_RemoveGitLabConnectedRepositoryRequest');
