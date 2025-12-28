<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscovery extends \Google\Model
{
  protected $apiGatewayType = GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscoveryApiGateway::class;
  protected $apiGatewayDataType = '';

  
  public function setApiGateway(GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscoveryApiGateway $apiGateway)
  {
    $this->apiGateway = $apiGateway;
  }
  
  public function getApiGateway()
  {
    return $this->apiGateway;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscovery::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscovery');
