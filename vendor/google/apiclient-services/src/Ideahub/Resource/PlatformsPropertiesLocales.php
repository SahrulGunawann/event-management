<?php


namespace Google\Service\Ideahub\Resource;

use Google\Service\Ideahub\GoogleSearchIdeahubV1betaListAvailableLocalesResponse;


class PlatformsPropertiesLocales extends \Google\Service\Resource
{
  
  public function listPlatformsPropertiesLocales($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleSearchIdeahubV1betaListAvailableLocalesResponse::class);
  }
}


class_alias(PlatformsPropertiesLocales::class, 'Google_Service_Ideahub_Resource_PlatformsPropertiesLocales');
