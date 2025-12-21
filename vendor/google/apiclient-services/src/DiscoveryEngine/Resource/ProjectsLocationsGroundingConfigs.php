<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1CheckGroundingRequest;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1CheckGroundingResponse;


class ProjectsLocationsGroundingConfigs extends \Google\Service\Resource
{
  
  public function check($groundingConfig, GoogleCloudDiscoveryengineV1CheckGroundingRequest $postBody, $optParams = [])
  {
    $params = ['groundingConfig' => $groundingConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('check', [$params], GoogleCloudDiscoveryengineV1CheckGroundingResponse::class);
  }
}


class_alias(ProjectsLocationsGroundingConfigs::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsGroundingConfigs');
