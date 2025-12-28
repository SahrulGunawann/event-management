<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1CancelDataLabelingJobRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1DataLabelingJob;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListDataLabelingJobsResponse;
use Google\Service\Aiplatform\GoogleLongrunningOperation;
use Google\Service\Aiplatform\GoogleProtobufEmpty;


class ProjectsLocationsDataLabelingJobs extends \Google\Service\Resource
{
  
  public function cancel($name, GoogleCloudAiplatformV1CancelDataLabelingJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], GoogleProtobufEmpty::class);
  }
  
  public function create($parent, GoogleCloudAiplatformV1DataLabelingJob $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1DataLabelingJob::class);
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
    return $this->call('get', [$params], GoogleCloudAiplatformV1DataLabelingJob::class);
  }
  
  public function listProjectsLocationsDataLabelingJobs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListDataLabelingJobsResponse::class);
  }
}


class_alias(ProjectsLocationsDataLabelingJobs::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsDataLabelingJobs');
