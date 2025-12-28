<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteRoomUpdatedMetadataRoomRenameMetadata extends \Google\Model
{
  
  public $newName;
  
  public $prevName;

  
  public function setNewName($newName)
  {
    $this->newName = $newName;
  }
  
  public function getNewName()
  {
    return $this->newName;
  }
  
  public function setPrevName($prevName)
  {
    $this->prevName = $prevName;
  }
  
  public function getPrevName()
  {
    return $this->prevName;
  }
}


class_alias(AppsDynamiteRoomUpdatedMetadataRoomRenameMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteRoomUpdatedMetadataRoomRenameMetadata');
