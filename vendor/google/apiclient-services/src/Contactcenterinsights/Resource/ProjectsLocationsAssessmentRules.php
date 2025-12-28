<?php


namespace Google\Service\Contactcenterinsights\Resource;

use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1AssessmentRule;
use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1ListAssessmentRulesResponse;
use Google\Service\Contactcenterinsights\GoogleProtobufEmpty;


class ProjectsLocationsAssessmentRules extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudContactcenterinsightsV1AssessmentRule $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudContactcenterinsightsV1AssessmentRule::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudContactcenterinsightsV1AssessmentRule::class);
  }
  
  public function listProjectsLocationsAssessmentRules($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudContactcenterinsightsV1ListAssessmentRulesResponse::class);
  }
  
  public function patch($name, GoogleCloudContactcenterinsightsV1AssessmentRule $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudContactcenterinsightsV1AssessmentRule::class);
  }
}


class_alias(ProjectsLocationsAssessmentRules::class, 'Google_Service_Contactcenterinsights_Resource_ProjectsLocationsAssessmentRules');
