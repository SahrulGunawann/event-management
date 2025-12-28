<?php


namespace Google\Service\Drive;

class DriveFileShortcutDetails extends \Google\Model
{
  
  public $targetId;
  
  public $targetMimeType;
  
  public $targetResourceKey;

  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
  
  public function setTargetMimeType($targetMimeType)
  {
    $this->targetMimeType = $targetMimeType;
  }
  
  public function getTargetMimeType()
  {
    return $this->targetMimeType;
  }
  
  public function setTargetResourceKey($targetResourceKey)
  {
    $this->targetResourceKey = $targetResourceKey;
  }
  
  public function getTargetResourceKey()
  {
    return $this->targetResourceKey;
  }
}


class_alias(DriveFileShortcutDetails::class, 'Google_Service_Drive_DriveFileShortcutDetails');
