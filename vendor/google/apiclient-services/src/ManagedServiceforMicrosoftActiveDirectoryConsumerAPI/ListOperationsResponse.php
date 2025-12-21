<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class ListOperationsResponse extends \Google\Collection
{
  protected $collection_key = 'operations';
  
  public $nextPageToken;
  protected $operationsType = Operation::class;
  protected $operationsDataType = 'array';

  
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
}


class_alias(ListOperationsResponse::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_ListOperationsResponse');
