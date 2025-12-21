<?php


namespace Google\Service\CloudBuild;

class GitLabRepository extends \Google\Model
{
  
  public $browseUri;
  
  public $description;
  
  public $displayName;
  
  public $name;
  protected $repositoryIdType = GitLabRepositoryId::class;
  protected $repositoryIdDataType = '';

  
  public function setBrowseUri($browseUri)
  {
    $this->browseUri = $browseUri;
  }
  
  public function getBrowseUri()
  {
    return $this->browseUri;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRepositoryId(GitLabRepositoryId $repositoryId)
  {
    $this->repositoryId = $repositoryId;
  }
  
  public function getRepositoryId()
  {
    return $this->repositoryId;
  }
}


class_alias(GitLabRepository::class, 'Google_Service_CloudBuild_GitLabRepository');
