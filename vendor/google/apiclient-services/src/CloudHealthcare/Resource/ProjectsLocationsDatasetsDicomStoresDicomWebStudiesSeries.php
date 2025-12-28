<?php


namespace Google\Service\CloudHealthcare\Resource;

use Google\Service\CloudHealthcare\SeriesMetrics;


class ProjectsLocationsDatasetsDicomStoresDicomWebStudiesSeries extends \Google\Service\Resource
{
  
  public function getSeriesMetrics($series, $optParams = [])
  {
    $params = ['series' => $series];
    $params = array_merge($params, $optParams);
    return $this->call('getSeriesMetrics', [$params], SeriesMetrics::class);
  }
}


class_alias(ProjectsLocationsDatasetsDicomStoresDicomWebStudiesSeries::class, 'Google_Service_CloudHealthcare_Resource_ProjectsLocationsDatasetsDicomStoresDicomWebStudiesSeries');
