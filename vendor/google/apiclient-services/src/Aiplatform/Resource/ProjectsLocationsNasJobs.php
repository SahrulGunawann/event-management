<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1CancelNasJobRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListNasJobsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1NasJob;
use Google\Service\Aiplatform\GoogleLongrunningOperation;
use Google\Service\Aiplatform\GoogleProtobufEmpty;


class ProjectsLocationsNasJobs extends \Google\Service\Resource
{
  
  public function cancel($name, GoogleCloudAiplatformV1CancelNasJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], GoogleProtobufEmpty::class);
  }
  
  public function create($parent, GoogleCloudAiplatformV1NasJob $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1NasJob::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1NasJob::class);
  }
  
  public function listProjectsLocationsNasJobs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListNasJobsResponse::class);
  }
}


class_alias(ProjectsLocationsNasJobs::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsNasJobs');
