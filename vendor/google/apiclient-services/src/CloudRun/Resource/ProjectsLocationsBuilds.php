<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\GoogleCloudRunV2SubmitBuildRequest;
use Google\Service\CloudRun\GoogleCloudRunV2SubmitBuildResponse;


class ProjectsLocationsBuilds extends \Google\Service\Resource
{
  
  public function submit($parent, GoogleCloudRunV2SubmitBuildRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('submit', [$params], GoogleCloudRunV2SubmitBuildResponse::class);
  }
}


class_alias(ProjectsLocationsBuilds::class, 'Google_Service_CloudRun_Resource_ProjectsLocationsBuilds');
