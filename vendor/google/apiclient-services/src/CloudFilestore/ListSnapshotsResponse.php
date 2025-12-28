<?php


namespace Google\Service\CloudFilestore;

class ListSnapshotsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $snapshotsType = Snapshot::class;
  protected $snapshotsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSnapshots($snapshots)
  {
    $this->snapshots = $snapshots;
  }
  
  public function getSnapshots()
  {
    return $this->snapshots;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListSnapshotsResponse::class, 'Google_Service_CloudFilestore_ListSnapshotsResponse');
