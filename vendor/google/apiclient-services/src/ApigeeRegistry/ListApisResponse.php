<?php


namespace Google\Service\ApigeeRegistry;

class ListApisResponse extends \Google\Collection
{
  protected $collection_key = 'apis';
  protected $apisType = Api::class;
  protected $apisDataType = 'array';
  
  public $nextPageToken;

  
  public function setApis($apis)
  {
    $this->apis = $apis;
  }
  
  public function getApis()
  {
    return $this->apis;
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


class_alias(ListApisResponse::class, 'Google_Service_ApigeeRegistry_ListApisResponse');
