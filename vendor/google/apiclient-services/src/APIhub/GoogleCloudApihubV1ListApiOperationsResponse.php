<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListApiOperationsResponse extends \Google\Collection
{
  protected $collection_key = 'apiOperations';
  protected $apiOperationsType = GoogleCloudApihubV1ApiOperation::class;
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


class_alias(GoogleCloudApihubV1ListApiOperationsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListApiOperationsResponse');
