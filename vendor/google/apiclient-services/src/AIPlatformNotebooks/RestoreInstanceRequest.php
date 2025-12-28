<?php


namespace Google\Service\AIPlatformNotebooks;

class RestoreInstanceRequest extends \Google\Model
{
  protected $snapshotType = Snapshot::class;
  protected $snapshotDataType = '';

  
  public function setSnapshot(Snapshot $snapshot)
  {
    $this->snapshot = $snapshot;
  }
  
  public function getSnapshot()
  {
    return $this->snapshot;
  }
}


class_alias(RestoreInstanceRequest::class, 'Google_Service_AIPlatformNotebooks_RestoreInstanceRequest');
