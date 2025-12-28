<?php


namespace Google\Service\SaaSServiceManagement;

class ListReplicationsInternalResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $replicationsInternalType = ReplicationInternal::class;
  protected $replicationsInternalDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReplicationsInternal($replicationsInternal)
  {
    $this->replicationsInternal = $replicationsInternal;
  }
  
  public function getReplicationsInternal()
  {
    return $this->replicationsInternal;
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


class_alias(ListReplicationsInternalResponse::class, 'Google_Service_SaaSServiceManagement_ListReplicationsInternalResponse');
