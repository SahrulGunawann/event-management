<?php


namespace Google\Service\Ideahub\Resource;

use Google\Service\Ideahub\GoogleSearchIdeahubV1betaTopicState;


class PlatformsPropertiesTopicStates extends \Google\Service\Resource
{
  
  public function patch($name, GoogleSearchIdeahubV1betaTopicState $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleSearchIdeahubV1betaTopicState::class);
  }
}


class_alias(PlatformsPropertiesTopicStates::class, 'Google_Service_Ideahub_Resource_PlatformsPropertiesTopicStates');
