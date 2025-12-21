<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListApisResponse extends \Google\Collection
{
  protected $collection_key = 'apis';
  protected $apisType = GoogleCloudApihubV1Api::class;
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


class_alias(GoogleCloudApihubV1ListApisResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListApisResponse');
