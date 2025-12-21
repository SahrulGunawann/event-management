<?php


namespace Google\Service\CloudHealthcare\Resource;

use Google\Service\CloudHealthcare\Operation;
use Google\Service\CloudHealthcare\SetBlobStorageSettingsRequest;
use Google\Service\CloudHealthcare\StudyMetrics;


class ProjectsLocationsDatasetsDicomStoresDicomWebStudies extends \Google\Service\Resource
{
  
  public function getStudyMetrics($study, $optParams = [])
  {
    $params = ['study' => $study];
    $params = array_merge($params, $optParams);
    return $this->call('getStudyMetrics', [$params], StudyMetrics::class);
  }
  
  public function setBlobStorageSettings($resource, SetBlobStorageSettingsRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setBlobStorageSettings', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsDatasetsDicomStoresDicomWebStudies::class, 'Google_Service_CloudHealthcare_Resource_ProjectsLocationsDatasetsDicomStoresDicomWebStudies');
