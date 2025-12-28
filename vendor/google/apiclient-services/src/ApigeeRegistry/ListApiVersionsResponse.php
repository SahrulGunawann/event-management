<?php


namespace Google\Service\ApigeeRegistry;

class ListApiVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'apiVersions';
  protected $apiVersionsType = ApiVersion::class;
  protected $apiVersionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setApiVersions($apiVersions)
  {
    $this->apiVersions = $apiVersions;
  }
  
  public function getApiVersions()
  {
    return $this->apiVersions;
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


class_alias(ListApiVersionsResponse::class, 'Google_Service_ApigeeRegistry_ListApiVersionsResponse');
