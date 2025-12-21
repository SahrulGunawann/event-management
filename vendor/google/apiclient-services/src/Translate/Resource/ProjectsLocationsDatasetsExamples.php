<?php


namespace Google\Service\Translate\Resource;

use Google\Service\Translate\ListExamplesResponse;


class ProjectsLocationsDatasetsExamples extends \Google\Service\Resource
{
  
  public function listProjectsLocationsDatasetsExamples($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListExamplesResponse::class);
  }
}


class_alias(ProjectsLocationsDatasetsExamples::class, 'Google_Service_Translate_Resource_ProjectsLocationsDatasetsExamples');
