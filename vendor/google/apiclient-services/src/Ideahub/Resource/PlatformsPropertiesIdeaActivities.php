<?php


namespace Google\Service\Ideahub\Resource;

use Google\Service\Ideahub\GoogleSearchIdeahubV1betaIdeaActivity;


class PlatformsPropertiesIdeaActivities extends \Google\Service\Resource
{
  
  public function create($parent, GoogleSearchIdeahubV1betaIdeaActivity $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleSearchIdeahubV1betaIdeaActivity::class);
  }
}


class_alias(PlatformsPropertiesIdeaActivities::class, 'Google_Service_Ideahub_Resource_PlatformsPropertiesIdeaActivities');
