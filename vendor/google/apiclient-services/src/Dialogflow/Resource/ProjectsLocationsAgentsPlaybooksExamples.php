<?php


namespace Google\Service\Dialogflow\Resource;

use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3Example;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3ListExamplesResponse;
use Google\Service\Dialogflow\GoogleProtobufEmpty;


class ProjectsLocationsAgentsPlaybooksExamples extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDialogflowCxV3Example $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDialogflowCxV3Example::class);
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
    return $this->call('get', [$params], GoogleCloudDialogflowCxV3Example::class);
  }
  
  public function listProjectsLocationsAgentsPlaybooksExamples($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDialogflowCxV3ListExamplesResponse::class);
  }
  
  public function patch($name, GoogleCloudDialogflowCxV3Example $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudDialogflowCxV3Example::class);
  }
}


class_alias(ProjectsLocationsAgentsPlaybooksExamples::class, 'Google_Service_Dialogflow_Resource_ProjectsLocationsAgentsPlaybooksExamples');
