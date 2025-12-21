<?php


namespace Google\Service\Apigateway;

class ApigatewayListGatewaysResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $gatewaysType = ApigatewayGateway::class;
  protected $gatewaysDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setGateways($gateways)
  {
    $this->gateways = $gateways;
  }
  
  public function getGateways()
  {
    return $this->gateways;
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


class_alias(ApigatewayListGatewaysResponse::class, 'Google_Service_Apigateway_ApigatewayListGatewaysResponse');
