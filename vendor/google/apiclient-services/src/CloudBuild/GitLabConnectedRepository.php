<?php


namespace Google\Service\CloudBuild;

class GitLabConnectedRepository extends \Google\Model
{
  
  public $parent;
  protected $repoType = GitLabRepositoryId::class;
  protected $repoDataType = '';
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setRepo(GitLabRepositoryId $repo)
  {
    $this->repo = $repo;
  }
  
  public function getRepo()
  {
    return $this->repo;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GitLabConnectedRepository::class, 'Google_Service_CloudBuild_GitLabConnectedRepository');
