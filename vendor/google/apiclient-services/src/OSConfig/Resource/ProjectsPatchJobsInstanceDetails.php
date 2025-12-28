<?php


namespace Google\Service\OSConfig\Resource;

use Google\Service\OSConfig\ListPatchJobInstanceDetailsResponse;


class ProjectsPatchJobsInstanceDetails extends \Google\Service\Resource
{
  
  public function listProjectsPatchJobsInstanceDetails($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPatchJobInstanceDetailsResponse::class);
  }
}


class_alias(ProjectsPatchJobsInstanceDetails::class, 'Google_Service_OSConfig_Resource_ProjectsPatchJobsInstanceDetails');
