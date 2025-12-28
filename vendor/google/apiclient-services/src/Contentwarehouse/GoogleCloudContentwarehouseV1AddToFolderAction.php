<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1AddToFolderAction extends \Google\Collection
{
  protected $collection_key = 'folders';
  
  public $folders;

  
  public function setFolders($folders)
  {
    $this->folders = $folders;
  }
  
  public function getFolders()
  {
    return $this->folders;
  }
}


class_alias(GoogleCloudContentwarehouseV1AddToFolderAction::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1AddToFolderAction');
