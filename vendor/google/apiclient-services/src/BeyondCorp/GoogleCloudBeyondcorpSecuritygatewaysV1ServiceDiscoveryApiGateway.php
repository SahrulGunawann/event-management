<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscoveryApiGateway extends \Google\Model
{
  protected $resourceOverrideType = GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscoveryApiGatewayOperationDescriptor::class;
  protected $resourceOverrideDataType = '';

  
  public function setResourceOverride(GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscoveryApiGatewayOperationDescriptor $resourceOverride)
  {
    $this->resourceOverride = $resourceOverride;
  }
  
  public function getResourceOverride()
  {
    return $this->resourceOverride;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscoveryApiGateway::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscoveryApiGateway');
