<?php


namespace Google\Service\CloudBuild;

class CreateGitLabConnectedRepositoryRequest extends \Google\Model
{
  protected $gitlabConnectedRepositoryType = GitLabConnectedRepository::class;
  protected $gitlabConnectedRepositoryDataType = '';
  
  public $parent;

  
  public function setGitlabConnectedRepository(GitLabConnectedRepository $gitlabConnectedRepository)
  {
    $this->gitlabConnectedRepository = $gitlabConnectedRepository;
  }
  
  public function getGitlabConnectedRepository()
  {
    return $this->gitlabConnectedRepository;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(CreateGitLabConnectedRepositoryRequest::class, 'Google_Service_CloudBuild_CreateGitLabConnectedRepositoryRequest');
