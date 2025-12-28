<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1p1beta1Resource extends \Google\Collection
{
  protected $collection_key = 'folders';
  protected $foldersType = GoogleCloudSecuritycenterV1p1beta1Folder::class;
  protected $foldersDataType = 'array';
  
  public $name;
  
  public $parent;
  
  public $parentDisplayName;
  
  public $project;
  
  public $projectDisplayName;

  
  public function setFolders($folders)
  {
    $this->folders = $folders;
  }
  
  public function getFolders()
  {
    return $this->folders;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setParentDisplayName($parentDisplayName)
  {
    $this->parentDisplayName = $parentDisplayName;
  }
  
  public function getParentDisplayName()
  {
    return $this->parentDisplayName;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setProjectDisplayName($projectDisplayName)
  {
    $this->projectDisplayName = $projectDisplayName;
  }
  
  public function getProjectDisplayName()
  {
    return $this->projectDisplayName;
  }
}


class_alias(GoogleCloudSecuritycenterV1p1beta1Resource::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1p1beta1Resource');
