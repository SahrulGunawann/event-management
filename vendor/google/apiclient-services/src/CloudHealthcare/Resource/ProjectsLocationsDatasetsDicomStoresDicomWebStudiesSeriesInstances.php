<?php


namespace Google\Service\CloudHealthcare\Resource;

use Google\Service\CloudHealthcare\StorageInfo;


class ProjectsLocationsDatasetsDicomStoresDicomWebStudiesSeriesInstances extends \Google\Service\Resource
{
  
  public function getStorageInfo($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getStorageInfo', [$params], StorageInfo::class);
  }
}


class_alias(ProjectsLocationsDatasetsDicomStoresDicomWebStudiesSeriesInstances::class, 'Google_Service_CloudHealthcare_Resource_ProjectsLocationsDatasetsDicomStoresDicomWebStudiesSeriesInstances');
