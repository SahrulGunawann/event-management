<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1ProvisionProjectRequest;
use Google\Service\DiscoveryEngine\GoogleLongrunningOperation;


class Projects extends \Google\Service\Resource
{
  
  public function provision($name, GoogleCloudDiscoveryengineV1ProvisionProjectRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('provision', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(Projects::class, 'Google_Service_DiscoveryEngine_Resource_Projects');
