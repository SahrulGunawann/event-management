<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1CacheConfig;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class Projects extends \Google\Service\Resource
{
  
  public function getCacheConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getCacheConfig', [$params], GoogleCloudAiplatformV1CacheConfig::class);
  }
  
  public function updateCacheConfig($name, GoogleCloudAiplatformV1CacheConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateCacheConfig', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(Projects::class, 'Google_Service_Aiplatform_Resource_Projects');
