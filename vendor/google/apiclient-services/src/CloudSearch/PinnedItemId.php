<?php


namespace Google\Service\CloudSearch;

class PinnedItemId extends \Google\Model
{
  
  public $driveId;

  
  public function setDriveId($driveId)
  {
    $this->driveId = $driveId;
  }
  
  public function getDriveId()
  {
    return $this->driveId;
  }
}


class_alias(PinnedItemId::class, 'Google_Service_CloudSearch_PinnedItemId');
