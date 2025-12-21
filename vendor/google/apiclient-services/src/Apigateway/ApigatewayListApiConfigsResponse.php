<?php


namespace Google\Service\Apigateway;

class ApigatewayListApiConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $apiConfigsType = ApigatewayApiConfig::class;
  protected $apiConfigsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setApiConfigs($apiConfigs)
  {
    $this->apiConfigs = $apiConfigs;
  }
  
  public function getApiConfigs()
  {
    return $this->apiConfigs;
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


class_alias(ApigatewayListApiConfigsResponse::class, 'Google_Service_Apigateway_ApigatewayListApiConfigsResponse');
