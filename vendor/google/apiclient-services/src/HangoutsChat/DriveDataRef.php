<?php


namespace Google\Service\HangoutsChat;

class DriveDataRef extends \Google\Model
{
  
  public $driveFileId;

  
  public function setDriveFileId($driveFileId)
  {
    $this->driveFileId = $driveFileId;
  }
  
  public function getDriveFileId()
  {
    return $this->driveFileId;
  }
}


class_alias(DriveDataRef::class, 'Google_Service_HangoutsChat_DriveDataRef');
