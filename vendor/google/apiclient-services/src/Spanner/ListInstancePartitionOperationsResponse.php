<?php


namespace Google\Service\Spanner;

class ListInstancePartitionOperationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableInstancePartitions';
  
  public $nextPageToken;
  protected $operationsType = Operation::class;
  protected $operationsDataType = 'array';
  
  public $unreachableInstancePartitions;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
  
  public function setUnreachableInstancePartitions($unreachableInstancePartitions)
  {
    $this->unreachableInstancePartitions = $unreachableInstancePartitions;
  }
  
  public function getUnreachableInstancePartitions()
  {
    return $this->unreachableInstancePartitions;
  }
}


class_alias(ListInstancePartitionOperationsResponse::class, 'Google_Service_Spanner_ListInstancePartitionOperationsResponse');
