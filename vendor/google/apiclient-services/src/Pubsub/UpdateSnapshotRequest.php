<?php


namespace Google\Service\Pubsub;

class UpdateSnapshotRequest extends \Google\Model
{
  protected $snapshotType = Snapshot::class;
  protected $snapshotDataType = '';
  
  public $updateMask;

  
  public function setSnapshot(Snapshot $snapshot)
  {
    $this->snapshot = $snapshot;
  }
  
  public function getSnapshot()
  {
    return $this->snapshot;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateSnapshotRequest::class, 'Google_Service_Pubsub_UpdateSnapshotRequest');
