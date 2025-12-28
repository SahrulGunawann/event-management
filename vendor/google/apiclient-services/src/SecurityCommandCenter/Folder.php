<?php


namespace Google\Service\SecurityCommandCenter;

class Folder extends \Google\Model
{
  
  public $resourceFolder;
  
  public $resourceFolderDisplayName;

  
  public function setResourceFolder($resourceFolder)
  {
    $this->resourceFolder = $resourceFolder;
  }
  
  public function getResourceFolder()
  {
    return $this->resourceFolder;
  }
  
  public function setResourceFolderDisplayName($resourceFolderDisplayName)
  {
    $this->resourceFolderDisplayName = $resourceFolderDisplayName;
  }
  
  public function getResourceFolderDisplayName()
  {
    return $this->resourceFolderDisplayName;
  }
}


class_alias(Folder::class, 'Google_Service_SecurityCommandCenter_Folder');
