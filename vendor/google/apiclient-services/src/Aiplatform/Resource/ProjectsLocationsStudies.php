<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListStudiesResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1LookupStudyRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1Study;
use Google\Service\Aiplatform\GoogleProtobufEmpty;


class ProjectsLocationsStudies extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1Study $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1Study::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1Study::class);
  }
  
  public function listProjectsLocationsStudies($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListStudiesResponse::class);
  }
  
  public function lookup($parent, GoogleCloudAiplatformV1LookupStudyRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], GoogleCloudAiplatformV1Study::class);
  }
}


class_alias(ProjectsLocationsStudies::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsStudies');
