<?php


namespace Google\Service\NetAppFiles;

class ListReplicationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $replicationsType = Replication::class;
  protected $replicationsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReplications($replications)
  {
    $this->replications = $replications;
  }
  
  public function getReplications()
  {
    return $this->replications;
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


class_alias(ListReplicationsResponse::class, 'Google_Service_NetAppFiles_ListReplicationsResponse');
