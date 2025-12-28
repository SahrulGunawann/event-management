<?php


namespace Google\Service\NetworkServices;

class ListGatewaysResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $gatewaysType = Gateway::class;
  protected $gatewaysDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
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
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListGatewaysResponse::class, 'Google_Service_NetworkServices_ListGatewaysResponse');
