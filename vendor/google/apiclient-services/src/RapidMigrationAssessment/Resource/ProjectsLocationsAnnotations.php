<?php


namespace Google\Service\RapidMigrationAssessment\Resource;

use Google\Service\RapidMigrationAssessment\Annotation;
use Google\Service\RapidMigrationAssessment\Operation;


class ProjectsLocationsAnnotations extends \Google\Service\Resource
{
  
  public function create($parent, Annotation $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Annotation::class);
  }
}


class_alias(ProjectsLocationsAnnotations::class, 'Google_Service_RapidMigrationAssessment_Resource_ProjectsLocationsAnnotations');
