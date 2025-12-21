<?php


namespace Google\Service\Contactcenterinsights\Resource;

use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1ListNotesResponse;
use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1Note;
use Google\Service\Contactcenterinsights\GoogleProtobufEmpty;


class ProjectsLocationsAuthorizedViewSetsAuthorizedViewsConversationsAssessmentsNotes extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudContactcenterinsightsV1Note $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudContactcenterinsightsV1Note::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function listProjectsLocationsAuthorizedViewSetsAuthorizedViewsConversationsAssessmentsNotes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudContactcenterinsightsV1ListNotesResponse::class);
  }
  
  public function patch($name, GoogleCloudContactcenterinsightsV1Note $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudContactcenterinsightsV1Note::class);
  }
}


class_alias(ProjectsLocationsAuthorizedViewSetsAuthorizedViewsConversationsAssessmentsNotes::class, 'Google_Service_Contactcenterinsights_Resource_ProjectsLocationsAuthorizedViewSetsAuthorizedViewsConversationsAssessmentsNotes');
