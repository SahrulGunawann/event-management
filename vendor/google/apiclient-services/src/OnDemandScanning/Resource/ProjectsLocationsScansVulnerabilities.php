<?php


namespace Google\Service\OnDemandScanning\Resource;

use Google\Service\OnDemandScanning\ListVulnerabilitiesResponseV1;


class ProjectsLocationsScansVulnerabilities extends \Google\Service\Resource
{
  
  public function listProjectsLocationsScansVulnerabilities($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListVulnerabilitiesResponseV1::class);
  }
}


class_alias(ProjectsLocationsScansVulnerabilities::class, 'Google_Service_OnDemandScanning_Resource_ProjectsLocationsScansVulnerabilities');
