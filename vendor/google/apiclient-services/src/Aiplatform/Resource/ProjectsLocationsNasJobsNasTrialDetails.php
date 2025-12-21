<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListNasTrialDetailsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1NasTrialDetail;


class ProjectsLocationsNasJobsNasTrialDetails extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1NasTrialDetail::class);
  }
  
  public function listProjectsLocationsNasJobsNasTrialDetails($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListNasTrialDetailsResponse::class);
  }
}


class_alias(ProjectsLocationsNasJobsNasTrialDetails::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsNasJobsNasTrialDetails');
