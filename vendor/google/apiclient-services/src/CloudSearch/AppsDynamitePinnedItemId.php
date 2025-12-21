<?php


namespace Google\Service\CloudSearch;

class AppsDynamitePinnedItemId extends \Google\Model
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


class_alias(AppsDynamitePinnedItemId::class, 'Google_Service_CloudSearch_AppsDynamitePinnedItemId');
