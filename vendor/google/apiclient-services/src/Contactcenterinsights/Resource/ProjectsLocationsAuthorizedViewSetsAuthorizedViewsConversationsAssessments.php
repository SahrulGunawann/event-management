<?php


namespace Google\Service\Contactcenterinsights\Resource;

use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1AppealAssessmentRequest;
use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1Assessment;
use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1FinalizeAssessmentRequest;
use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1ListAssessmentsResponse;
use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1PublishAssessmentRequest;
use Google\Service\Contactcenterinsights\GoogleProtobufEmpty;


class ProjectsLocationsAuthorizedViewSetsAuthorizedViewsConversationsAssessments extends \Google\Service\Resource
{
  
  public function appeal($name, GoogleCloudContactcenterinsightsV1AppealAssessmentRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('appeal', [$params], GoogleCloudContactcenterinsightsV1Assessment::class);
  }
  
  public function create($parent, GoogleCloudContactcenterinsightsV1Assessment $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudContactcenterinsightsV1Assessment::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function finalize($name, GoogleCloudContactcenterinsightsV1FinalizeAssessmentRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('finalize', [$params], GoogleCloudContactcenterinsightsV1Assessment::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudContactcenterinsightsV1Assessment::class);
  }
  
  public function listProjectsLocationsAuthorizedViewSetsAuthorizedViewsConversationsAssessments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudContactcenterinsightsV1ListAssessmentsResponse::class);
  }
  
  public function publish($name, GoogleCloudContactcenterinsightsV1PublishAssessmentRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('publish', [$params], GoogleCloudContactcenterinsightsV1Assessment::class);
  }
}


class_alias(ProjectsLocationsAuthorizedViewSetsAuthorizedViewsConversationsAssessments::class, 'Google_Service_Contactcenterinsights_Resource_ProjectsLocationsAuthorizedViewSetsAuthorizedViewsConversationsAssessments');
