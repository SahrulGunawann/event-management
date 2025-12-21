<?php


namespace Google\Service\Ideahub\Resource;

use Google\Service\Ideahub\GoogleSearchIdeahubV1betaIdeaState;


class PlatformsPropertiesIdeaStates extends \Google\Service\Resource
{
  
  public function patch($name, GoogleSearchIdeahubV1betaIdeaState $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleSearchIdeahubV1betaIdeaState::class);
  }
}


class_alias(PlatformsPropertiesIdeaStates::class, 'Google_Service_Ideahub_Resource_PlatformsPropertiesIdeaStates');
