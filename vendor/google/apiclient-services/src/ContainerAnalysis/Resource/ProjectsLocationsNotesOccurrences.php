<?php


namespace Google\Service\ContainerAnalysis\Resource;

use Google\Service\ContainerAnalysis\ListNoteOccurrencesResponse;


class ProjectsLocationsNotesOccurrences extends \Google\Service\Resource
{
  
  public function listProjectsLocationsNotesOccurrences($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNoteOccurrencesResponse::class);
  }
}


class_alias(ProjectsLocationsNotesOccurrences::class, 'Google_Service_ContainerAnalysis_Resource_ProjectsLocationsNotesOccurrences');
