<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LockStatus extends \Google\Model
{
  
  public $locked;

  
  public function setLocked($locked)
  {
    $this->locked = $locked;
  }
  
  public function getLocked()
  {
    return $this->locked;
  }
}


class_alias(GoogleAppsDriveLabelsV2LockStatus::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LockStatus');
