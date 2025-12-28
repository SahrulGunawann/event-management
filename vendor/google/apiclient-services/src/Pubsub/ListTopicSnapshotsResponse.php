<?php


namespace Google\Service\Pubsub;

class ListTopicSnapshotsResponse extends \Google\Collection
{
  protected $collection_key = 'snapshots';
  
  public $nextPageToken;
  
  public $snapshots;

  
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


class_alias(ListTopicSnapshotsResponse::class, 'Google_Service_Pubsub_ListTopicSnapshotsResponse');
