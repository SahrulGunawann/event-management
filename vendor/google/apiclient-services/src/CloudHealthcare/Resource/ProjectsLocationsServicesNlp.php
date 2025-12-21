<?php


namespace Google\Service\CloudHealthcare\Resource;

use Google\Service\CloudHealthcare\AnalyzeEntitiesRequest;
use Google\Service\CloudHealthcare\AnalyzeEntitiesResponse;


class ProjectsLocationsServicesNlp extends \Google\Service\Resource
{
  
  public function analyzeEntities($nlpService, AnalyzeEntitiesRequest $postBody, $optParams = [])
  {
    $params = ['nlpService' => $nlpService, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('analyzeEntities', [$params], AnalyzeEntitiesResponse::class);
  }
}


class_alias(ProjectsLocationsServicesNlp::class, 'Google_Service_CloudHealthcare_Resource_ProjectsLocationsServicesNlp');
