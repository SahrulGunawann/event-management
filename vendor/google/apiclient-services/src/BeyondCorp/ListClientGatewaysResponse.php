<?php


namespace Google\Service\BeyondCorp;

class ListClientGatewaysResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $clientGatewaysType = ClientGateway::class;
  protected $clientGatewaysDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setClientGateways($clientGateways)
  {
    $this->clientGateways = $clientGateways;
  }
  
  public function getClientGateways()
  {
    return $this->clientGateways;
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


class_alias(ListClientGatewaysResponse::class, 'Google_Service_BeyondCorp_ListClientGatewaysResponse');
