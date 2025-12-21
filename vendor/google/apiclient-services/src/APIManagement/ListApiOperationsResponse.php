<?php


namespace Google\Service\APIManagement;

class ListApiOperationsResponse extends \Google\Collection
{
  protected $collection_key = 'apiOperations';
  protected $apiOperationsType = ApiOperation::class;
  protected $apiOperationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setApiOperations($apiOperations)
  {
    $this->apiOperations = $apiOperations;
  }
  
  public function getApiOperations()
  {
    return $this->apiOperations;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListApiOperationsResponse::class, 'Google_Service_APIManagement_ListApiOperationsResponse');
