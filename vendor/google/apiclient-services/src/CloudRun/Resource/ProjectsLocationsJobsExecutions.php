<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\GoogleCloudRunV2CancelExecutionRequest;
use Google\Service\CloudRun\GoogleCloudRunV2Execution;
use Google\Service\CloudRun\GoogleCloudRunV2ExportStatusResponse;
use Google\Service\CloudRun\GoogleCloudRunV2ListExecutionsResponse;
use Google\Service\CloudRun\GoogleLongrunningOperation;


class ProjectsLocationsJobsExecutions extends \Google\Service\Resource
{
  
  public function cancel($name, GoogleCloudRunV2CancelExecutionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], GoogleLongrunningOperation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function exportStatus($name, $operationId, $optParams = [])
  {
    $params = ['name' => $name, 'operationId' => $operationId];
    $params = array_merge($params, $optParams);
    return $this->call('exportStatus', [$params], GoogleCloudRunV2ExportStatusResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudRunV2Execution::class);
  }
  
  public function listProjectsLocationsJobsExecutions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudRunV2ListExecutionsResponse::class);
  }
}


class_alias(ProjectsLocationsJobsExecutions::class, 'Google_Service_CloudRun_Resource_ProjectsLocationsJobsExecutions');
