<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaGenerateTokenResponse;


class Callback extends \Google\Service\Resource
{
  
  public function generateToken($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('generateToken', [$params], GoogleCloudIntegrationsV1alphaGenerateTokenResponse::class);
  }
}


class_alias(Callback::class, 'Google_Service_Integrations_Resource_Callback');
