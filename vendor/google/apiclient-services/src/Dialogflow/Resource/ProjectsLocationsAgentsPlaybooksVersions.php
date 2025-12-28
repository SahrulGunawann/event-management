<?php


namespace Google\Service\Dialogflow\Resource;

use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3ListPlaybookVersionsResponse;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3PlaybookVersion;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3RestorePlaybookVersionRequest;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3RestorePlaybookVersionResponse;
use Google\Service\Dialogflow\GoogleProtobufEmpty;


class ProjectsLocationsAgentsPlaybooksVersions extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDialogflowCxV3PlaybookVersion $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDialogflowCxV3PlaybookVersion::class);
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
    return $this->call('get', [$params], GoogleCloudDialogflowCxV3PlaybookVersion::class);
  }
  
  public function listProjectsLocationsAgentsPlaybooksVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDialogflowCxV3ListPlaybookVersionsResponse::class);
  }
  
  public function restore($name, GoogleCloudDialogflowCxV3RestorePlaybookVersionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('restore', [$params], GoogleCloudDialogflowCxV3RestorePlaybookVersionResponse::class);
  }
}


class_alias(ProjectsLocationsAgentsPlaybooksVersions::class, 'Google_Service_Dialogflow_Resource_ProjectsLocationsAgentsPlaybooksVersions');
