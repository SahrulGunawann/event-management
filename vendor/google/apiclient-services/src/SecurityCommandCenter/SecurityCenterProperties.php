<?php


namespace Google\Service\SecurityCommandCenter;

class SecurityCenterProperties extends \Google\Collection
{
  protected $collection_key = 'resourceOwners';
  protected $foldersType = Folder::class;
  protected $foldersDataType = 'array';
  
  public $resourceDisplayName;
  
  public $resourceName;
  
  public $resourceOwners;
  
  public $resourceParent;
  
  public $resourceParentDisplayName;
  
  public $resourceProject;
  
  public $resourceProjectDisplayName;
  
  public $resourceType;

  
  public function setFolders($folders)
  {
    $this->folders = $folders;
  }
  
  public function getFolders()
  {
    return $this->folders;
  }
  
  public function setResourceDisplayName($resourceDisplayName)
  {
    $this->resourceDisplayName = $resourceDisplayName;
  }
  
  public function getResourceDisplayName()
  {
    return $this->resourceDisplayName;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setResourceOwners($resourceOwners)
  {
    $this->resourceOwners = $resourceOwners;
  }
  
  public function getResourceOwners()
  {
    return $this->resourceOwners;
  }
  
  public function setResourceParent($resourceParent)
  {
    $this->resourceParent = $resourceParent;
  }
  
  public function getResourceParent()
  {
    return $this->resourceParent;
  }
  
  public function setResourceParentDisplayName($resourceParentDisplayName)
  {
    $this->resourceParentDisplayName = $resourceParentDisplayName;
  }
  
  public function getResourceParentDisplayName()
  {
    return $this->resourceParentDisplayName;
  }
  
  public function setResourceProject($resourceProject)
  {
    $this->resourceProject = $resourceProject;
  }
  
  public function getResourceProject()
  {
    return $this->resourceProject;
  }
  
  public function setResourceProjectDisplayName($resourceProjectDisplayName)
  {
    $this->resourceProjectDisplayName = $resourceProjectDisplayName;
  }
  
  public function getResourceProjectDisplayName()
  {
    return $this->resourceProjectDisplayName;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(SecurityCenterProperties::class, 'Google_Service_SecurityCommandCenter_SecurityCenterProperties');
