<?php


namespace Google\Service\CloudHealthcare\Resource;

use Google\Service\CloudHealthcare\HttpBody;


class ProjectsLocationsDatasetsDicomStoresStudiesSeriesInstancesBulkdata extends \Google\Service\Resource
{
  
  public function retrieveBulkdata($parent, $dicomWebPath, $optParams = [])
  {
    $params = ['parent' => $parent, 'dicomWebPath' => $dicomWebPath];
    $params = array_merge($params, $optParams);
    return $this->call('retrieveBulkdata', [$params], HttpBody::class);
  }
}


class_alias(ProjectsLocationsDatasetsDicomStoresStudiesSeriesInstancesBulkdata::class, 'Google_Service_CloudHealthcare_Resource_ProjectsLocationsDatasetsDicomStoresStudiesSeriesInstancesBulkdata');
