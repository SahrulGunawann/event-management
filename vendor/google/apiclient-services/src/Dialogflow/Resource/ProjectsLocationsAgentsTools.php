<?php


namespace Google\Service\Dialogflow\Resource;

use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3ListToolsResponse;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3Tool;
use Google\Service\Dialogflow\GoogleProtobufEmpty;


class ProjectsLocationsAgentsTools extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDialogflowCxV3Tool $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDialogflowCxV3Tool::class);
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
    return $this->call('get', [$params], GoogleCloudDialogflowCxV3Tool::class);
  }
  
  public function listProjectsLocationsAgentsTools($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDialogflowCxV3ListToolsResponse::class);
  }
  
  public function patch($name, GoogleCloudDialogflowCxV3Tool $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudDialogflowCxV3Tool::class);
  }
}


class_alias(ProjectsLocationsAgentsTools::class, 'Google_Service_Dialogflow_Resource_ProjectsLocationsAgentsTools');
