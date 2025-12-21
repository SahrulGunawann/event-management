<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaEnumerateConnectorPlatformRegionsResponse;


class ConnectorPlatformRegions extends \Google\Service\Resource
{
  
  public function enumerate($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('enumerate', [$params], GoogleCloudIntegrationsV1alphaEnumerateConnectorPlatformRegionsResponse::class);
  }
}


class_alias(ConnectorPlatformRegions::class, 'Google_Service_Integrations_Resource_ConnectorPlatformRegions');
