<?php


namespace Google\Service\CloudResourceManager;

class MoveFolderMetadata extends \Google\Model
{
  
  public $destinationParent;
  
  public $displayName;
  
  public $sourceParent;

  
  public function setDestinationParent($destinationParent)
  {
    $this->destinationParent = $destinationParent;
  }
  
  public function getDestinationParent()
  {
    return $this->destinationParent;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setSourceParent($sourceParent)
  {
    $this->sourceParent = $sourceParent;
  }
  
  public function getSourceParent()
  {
    return $this->sourceParent;
  }
}


class_alias(MoveFolderMetadata::class, 'Google_Service_CloudResourceManager_MoveFolderMetadata');
