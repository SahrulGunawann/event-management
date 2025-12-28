<?php


namespace Google\Service\HangoutsChat;

class DriveLinkData extends \Google\Model
{
  protected $driveDataRefType = DriveDataRef::class;
  protected $driveDataRefDataType = '';
  
  public $mimeType;

  
  public function setDriveDataRef(DriveDataRef $driveDataRef)
  {
    $this->driveDataRef = $driveDataRef;
  }
  
  public function getDriveDataRef()
  {
    return $this->driveDataRef;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(DriveLinkData::class, 'Google_Service_HangoutsChat_DriveLinkData');
