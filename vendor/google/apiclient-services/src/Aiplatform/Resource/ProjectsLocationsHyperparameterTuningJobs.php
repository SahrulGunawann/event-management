<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1CancelHyperparameterTuningJobRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1HyperparameterTuningJob;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListHyperparameterTuningJobsResponse;
use Google\Service\Aiplatform\GoogleLongrunningOperation;
use Google\Service\Aiplatform\GoogleProtobufEmpty;


class ProjectsLocationsHyperparameterTuningJobs extends \Google\Service\Resource
{
  
  public function cancel($name, GoogleCloudAiplatformV1CancelHyperparameterTuningJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], GoogleProtobufEmpty::class);
  }
  
  public function create($parent, GoogleCloudAiplatformV1HyperparameterTuningJob $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1HyperparameterTuningJob::class);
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
    return $this->call('get', [$params], GoogleCloudAiplatformV1HyperparameterTuningJob::class);
  }
  
  public function listProjectsLocationsHyperparameterTuningJobs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListHyperparameterTuningJobsResponse::class);
  }
}


class_alias(ProjectsLocationsHyperparameterTuningJobs::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsHyperparameterTuningJobs');
