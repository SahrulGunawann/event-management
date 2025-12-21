<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\CancelImageImportJobRequest;
use Google\Service\VMMigrationService\ImageImportJob;
use Google\Service\VMMigrationService\ListImageImportJobsResponse;
use Google\Service\VMMigrationService\Operation;


class ProjectsLocationsImageImportsImageImportJobs extends \Google\Service\Resource
{
  
  public function cancel($name, CancelImageImportJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ImageImportJob::class);
  }
  
  public function listProjectsLocationsImageImportsImageImportJobs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListImageImportJobsResponse::class);
  }
}


class_alias(ProjectsLocationsImageImportsImageImportJobs::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsImageImportsImageImportJobs');
