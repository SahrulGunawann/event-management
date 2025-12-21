<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaGetClientMetadataResponse;


class Projects extends \Google\Service\Resource
{
  
  public function getClientmetadata($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('getClientmetadata', [$params], GoogleCloudIntegrationsV1alphaGetClientMetadataResponse::class);
  }
}


class_alias(Projects::class, 'Google_Service_Integrations_Resource_Projects');
