<?php


namespace Google\Service\Dataflow;

class ListSnapshotsResponse extends \Google\Collection
{
  protected $collection_key = 'snapshots';
  protected $snapshotsType = Snapshot::class;
  protected $snapshotsDataType = 'array';

  
  public function setSnapshots($snapshots)
  {
    $this->snapshots = $snapshots;
  }
  
  public function getSnapshots()
  {
    return $this->snapshots;
  }
}


class_alias(ListSnapshotsResponse::class, 'Google_Service_Dataflow_ListSnapshotsResponse');
