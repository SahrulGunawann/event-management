<?php


namespace Google\Service\SecurityCommandCenter;

class GcpMetadata extends \Google\Collection
{
  protected $collection_key = 'folders';
  protected $foldersType = GoogleCloudSecuritycenterV2Folder::class;
  protected $foldersDataType = 'array';
  
  public $organization;
  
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
  
  public function setOrganization($organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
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


class_alias(GcpMetadata::class, 'Google_Service_SecurityCommandCenter_GcpMetadata');
