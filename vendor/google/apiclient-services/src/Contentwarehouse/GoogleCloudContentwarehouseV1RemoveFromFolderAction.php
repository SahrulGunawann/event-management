<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1RemoveFromFolderAction extends \Google\Model
{
  
  public $condition;
  
  public $folder;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setFolder($folder)
  {
    $this->folder = $folder;
  }
  
  public function getFolder()
  {
    return $this->folder;
  }
}


class_alias(GoogleCloudContentwarehouseV1RemoveFromFolderAction::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1RemoveFromFolderAction');
