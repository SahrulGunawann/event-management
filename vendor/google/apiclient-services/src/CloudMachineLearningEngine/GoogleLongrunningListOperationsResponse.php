<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleLongrunningListOperationsResponse extends \Google\Collection
{
  protected $collection_key = 'operations';
  
  public $nextPageToken;
  protected $operationsType = GoogleLongrunningOperation::class;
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


class_alias(GoogleLongrunningListOperationsResponse::class, 'Google_Service_CloudMachineLearningEngine_GoogleLongrunningListOperationsResponse');
