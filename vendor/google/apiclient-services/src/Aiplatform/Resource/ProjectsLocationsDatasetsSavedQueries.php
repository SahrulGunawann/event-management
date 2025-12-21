<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListSavedQueriesResponse;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsDatasetsSavedQueries extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listProjectsLocationsDatasetsSavedQueries($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListSavedQueriesResponse::class);
  }
}


class_alias(ProjectsLocationsDatasetsSavedQueries::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsDatasetsSavedQueries');
