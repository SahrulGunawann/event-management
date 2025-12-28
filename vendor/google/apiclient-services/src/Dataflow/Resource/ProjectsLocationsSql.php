<?php


namespace Google\Service\Dataflow\Resource;

use Google\Service\Dataflow\ValidateResponse;


class ProjectsLocationsSql extends \Google\Service\Resource
{
  
  public function validate($projectId, $location, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location];
    $params = array_merge($params, $optParams);
    return $this->call('validate', [$params], ValidateResponse::class);
  }
}


class_alias(ProjectsLocationsSql::class, 'Google_Service_Dataflow_Resource_ProjectsLocationsSql');
