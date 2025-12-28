<?php


namespace Google\Service\OnDemandScanning\Resource;

use Google\Service\OnDemandScanning\AnalyzePackagesRequestV1;
use Google\Service\OnDemandScanning\Operation;


class ProjectsLocationsScans extends \Google\Service\Resource
{
  
  public function analyzePackages($parent, AnalyzePackagesRequestV1 $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('analyzePackages', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsScans::class, 'Google_Service_OnDemandScanning_Resource_ProjectsLocationsScans');
