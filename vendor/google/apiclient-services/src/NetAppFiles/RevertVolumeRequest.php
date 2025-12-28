<?php


namespace Google\Service\NetAppFiles;

class RevertVolumeRequest extends \Google\Model
{
  
  public $snapshotId;

  
  public function setSnapshotId($snapshotId)
  {
    $this->snapshotId = $snapshotId;
  }
  
  public function getSnapshotId()
  {
    return $this->snapshotId;
  }
}


class_alias(RevertVolumeRequest::class, 'Google_Service_NetAppFiles_RevertVolumeRequest');
