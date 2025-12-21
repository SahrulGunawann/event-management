<?php


namespace Google\Service\Spanner;

class ListInstancePartitionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $instancePartitionsType = InstancePartition::class;
  protected $instancePartitionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setInstancePartitions($instancePartitions)
  {
    $this->instancePartitions = $instancePartitions;
  }
  
  public function getInstancePartitions()
  {
    return $this->instancePartitions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListInstancePartitionsResponse::class, 'Google_Service_Spanner_ListInstancePartitionsResponse');
