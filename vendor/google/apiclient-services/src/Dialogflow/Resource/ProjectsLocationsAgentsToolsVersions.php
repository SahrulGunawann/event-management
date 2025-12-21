<?php


namespace Google\Service\Dialogflow\Resource;

use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3ListToolVersionsResponse;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3RestoreToolVersionRequest;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3RestoreToolVersionResponse;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3ToolVersion;
use Google\Service\Dialogflow\GoogleProtobufEmpty;


class ProjectsLocationsAgentsToolsVersions extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDialogflowCxV3ToolVersion $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDialogflowCxV3ToolVersion::class);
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
    return $this->call('get', [$params], GoogleCloudDialogflowCxV3ToolVersion::class);
  }
  
  public function listProjectsLocationsAgentsToolsVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDialogflowCxV3ListToolVersionsResponse::class);
  }
  
  public function restore($name, GoogleCloudDialogflowCxV3RestoreToolVersionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('restore', [$params], GoogleCloudDialogflowCxV3RestoreToolVersionResponse::class);
  }
}


class_alias(ProjectsLocationsAgentsToolsVersions::class, 'Google_Service_Dialogflow_Resource_ProjectsLocationsAgentsToolsVersions');
