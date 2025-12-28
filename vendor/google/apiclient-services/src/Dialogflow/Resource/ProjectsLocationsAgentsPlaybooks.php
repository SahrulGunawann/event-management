<?php


namespace Google\Service\Dialogflow\Resource;

use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3ExportPlaybookRequest;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3ImportPlaybookRequest;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3ListPlaybooksResponse;
use Google\Service\Dialogflow\GoogleCloudDialogflowCxV3Playbook;
use Google\Service\Dialogflow\GoogleLongrunningOperation;
use Google\Service\Dialogflow\GoogleProtobufEmpty;


class ProjectsLocationsAgentsPlaybooks extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDialogflowCxV3Playbook $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDialogflowCxV3Playbook::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function export($name, GoogleCloudDialogflowCxV3ExportPlaybookRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('export', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDialogflowCxV3Playbook::class);
  }
  
  public function import($parent, GoogleCloudDialogflowCxV3ImportPlaybookRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('import', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listProjectsLocationsAgentsPlaybooks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDialogflowCxV3ListPlaybooksResponse::class);
  }
  
  public function patch($name, GoogleCloudDialogflowCxV3Playbook $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudDialogflowCxV3Playbook::class);
  }
}


class_alias(ProjectsLocationsAgentsPlaybooks::class, 'Google_Service_Dialogflow_Resource_ProjectsLocationsAgentsPlaybooks');
