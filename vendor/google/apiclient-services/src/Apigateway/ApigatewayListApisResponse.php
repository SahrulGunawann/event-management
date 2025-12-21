<?php


namespace Google\Service\Apigateway;

class ApigatewayListApisResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $apisType = ApigatewayApi::class;
  protected $apisDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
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
  
  public function setUnreachableLocations($unreachableLocations)
  {
    $this->unreachableLocations = $unreachableLocations;
  }
  
  public function getUnreachableLocations()
  {
    return $this->unreachableLocations;
  }
}


class_alias(ApigatewayListApisResponse::class, 'Google_Service_Apigateway_ApigatewayListApisResponse');
