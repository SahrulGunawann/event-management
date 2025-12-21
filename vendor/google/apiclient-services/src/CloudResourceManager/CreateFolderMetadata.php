<?php


namespace Google\Service\CloudResourceManager;

class CreateFolderMetadata extends \Google\Model
{
  
  public $displayName;
  
  public $parent;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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


class_alias(CreateFolderMetadata::class, 'Google_Service_CloudResourceManager_CreateFolderMetadata');
