<?php


namespace Google\Service\Tasks;

class DriveResourceInfo extends \Google\Model
{
  
  public $driveFileId;
  
  public $resourceKey;

  
  public function setDriveFileId($driveFileId)
  {
    $this->driveFileId = $driveFileId;
  }
  
  public function getDriveFileId()
  {
    return $this->driveFileId;
  }
  
  public function setResourceKey($resourceKey)
  {
    $this->resourceKey = $resourceKey;
  }
  
  public function getResourceKey()
  {
    return $this->resourceKey;
  }
}


class_alias(DriveResourceInfo::class, 'Google_Service_Tasks_DriveResourceInfo');
