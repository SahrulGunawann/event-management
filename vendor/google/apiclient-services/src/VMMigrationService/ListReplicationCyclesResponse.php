<?php


namespace Google\Service\VMMigrationService;

class ListReplicationCyclesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $replicationCyclesType = ReplicationCycle::class;
  protected $replicationCyclesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReplicationCycles($replicationCycles)
  {
    $this->replicationCycles = $replicationCycles;
  }
  
  public function getReplicationCycles()
  {
    return $this->replicationCycles;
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


class_alias(ListReplicationCyclesResponse::class, 'Google_Service_VMMigrationService_ListReplicationCyclesResponse');
