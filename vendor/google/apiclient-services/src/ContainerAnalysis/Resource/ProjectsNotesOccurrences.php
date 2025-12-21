<?php


namespace Google\Service\ContainerAnalysis\Resource;

use Google\Service\ContainerAnalysis\ListNoteOccurrencesResponse;


class ProjectsNotesOccurrences extends \Google\Service\Resource
{
  
  public function listProjectsNotesOccurrences($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNoteOccurrencesResponse::class);
  }
}


class_alias(ProjectsNotesOccurrences::class, 'Google_Service_ContainerAnalysis_Resource_ProjectsNotesOccurrences');
