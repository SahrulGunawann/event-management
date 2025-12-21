<?php


namespace Google\Service\DriveActivity;

class DriveFolder extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_MY_DRIVE_ROOT = 'MY_DRIVE_ROOT';
  
  public const TYPE_SHARED_DRIVE_ROOT = 'SHARED_DRIVE_ROOT';
  
  public const TYPE_STANDARD_FOLDER = 'STANDARD_FOLDER';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(DriveFolder::class, 'Google_Service_DriveActivity_DriveFolder');
