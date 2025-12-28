<?php


namespace Google\Service\BeyondCorp;

class ListAppGatewaysResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $appGatewaysType = AppGateway::class;
  protected $appGatewaysDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAppGateways($appGateways)
  {
    $this->appGateways = $appGateways;
  }
  
  public function getAppGateways()
  {
    return $this->appGateways;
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


class_alias(ListAppGatewaysResponse::class, 'Google_Service_BeyondCorp_ListAppGatewaysResponse');
