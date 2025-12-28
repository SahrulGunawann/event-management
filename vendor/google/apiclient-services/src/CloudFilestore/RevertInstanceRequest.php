<?php


namespace Google\Service\CloudFilestore;

class RevertInstanceRequest extends \Google\Model
{
  
  public $targetSnapshotId;

  
  public function setTargetSnapshotId($targetSnapshotId)
  {
    $this->targetSnapshotId = $targetSnapshotId;
  }
  
  public function getTargetSnapshotId()
  {
    return $this->targetSnapshotId;
  }
}


class_alias(RevertInstanceRequest::class, 'Google_Service_CloudFilestore_RevertInstanceRequest');
