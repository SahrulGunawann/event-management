<?php


namespace Google\Service\Contactcenterinsights\Resource;

use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1ListQaQuestionTagsResponse;
use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1QaQuestionTag;
use Google\Service\Contactcenterinsights\GoogleLongrunningOperation;


class ProjectsLocationsQaQuestionTags extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudContactcenterinsightsV1QaQuestionTag $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudContactcenterinsightsV1QaQuestionTag::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudContactcenterinsightsV1QaQuestionTag::class);
  }
  
  public function listProjectsLocationsQaQuestionTags($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudContactcenterinsightsV1ListQaQuestionTagsResponse::class);
  }
  
  public function patch($name, GoogleCloudContactcenterinsightsV1QaQuestionTag $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsQaQuestionTags::class, 'Google_Service_Contactcenterinsights_Resource_ProjectsLocationsQaQuestionTags');
