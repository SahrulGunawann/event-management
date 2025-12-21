<?php


namespace Google\Service\CloudBuild;

class CreateRepositoryRequest extends \Google\Model
{
  
  public $parent;
  protected $repositoryType = Repository::class;
  protected $repositoryDataType = '';
  
  public $repositoryId;

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setRepository(Repository $repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
  
  public function setRepositoryId($repositoryId)
  {
    $this->repositoryId = $repositoryId;
  }
  
  public function getRepositoryId()
  {
    return $this->repositoryId;
  }
}


class_alias(CreateRepositoryRequest::class, 'Google_Service_CloudBuild_CreateRepositoryRequest');
