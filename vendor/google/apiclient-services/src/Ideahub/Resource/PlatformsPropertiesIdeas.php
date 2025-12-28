<?php


namespace Google\Service\Ideahub\Resource;

use Google\Service\Ideahub\GoogleSearchIdeahubV1betaListIdeasResponse;


class PlatformsPropertiesIdeas extends \Google\Service\Resource
{
  
  public function listPlatformsPropertiesIdeas($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleSearchIdeahubV1betaListIdeasResponse::class);
  }
}


class_alias(PlatformsPropertiesIdeas::class, 'Google_Service_Ideahub_Resource_PlatformsPropertiesIdeas');
