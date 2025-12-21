<?php


namespace Google\Service\ApigeeRegistry;

class ListApiSpecsResponse extends \Google\Collection
{
  protected $collection_key = 'apiSpecs';
  protected $apiSpecsType = ApiSpec::class;
  protected $apiSpecsDataType = 'array';
  
  public $nextPageToken;

  
  public function setApiSpecs($apiSpecs)
  {
    $this->apiSpecs = $apiSpecs;
  }
  
  public function getApiSpecs()
  {
    return $this->apiSpecs;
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


class_alias(ListApiSpecsResponse::class, 'Google_Service_ApigeeRegistry_ListApiSpecsResponse');
