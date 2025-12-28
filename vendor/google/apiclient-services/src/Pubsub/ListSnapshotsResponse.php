<?php


namespace Google\Service\Pubsub;

class ListSnapshotsResponse extends \Google\Collection
{
  protected $collection_key = 'snapshots';
  
  public $nextPageToken;
  protected $snapshotsType = Snapshot::class;
  protected $snapshotsDataType = 'array';

  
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
}


class_alias(ListSnapshotsResponse::class, 'Google_Service_Pubsub_ListSnapshotsResponse');
