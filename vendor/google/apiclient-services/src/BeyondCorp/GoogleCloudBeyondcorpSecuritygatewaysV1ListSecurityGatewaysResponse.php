<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1ListSecurityGatewaysResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $securityGatewaysType = GoogleCloudBeyondcorpSecuritygatewaysV1SecurityGateway::class;
  protected $securityGatewaysDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityGateways($securityGateways)
  {
    $this->securityGateways = $securityGateways;
  }
  
  public function getSecurityGateways()
  {
    return $this->securityGateways;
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


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1ListSecurityGatewaysResponse::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1ListSecurityGatewaysResponse');
