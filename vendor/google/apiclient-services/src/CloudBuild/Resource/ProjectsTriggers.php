<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\BuildTrigger;
use Google\Service\CloudBuild\CloudbuildEmpty;
use Google\Service\CloudBuild\HttpBody;
use Google\Service\CloudBuild\ListBuildTriggersResponse;
use Google\Service\CloudBuild\Operation;
use Google\Service\CloudBuild\ReceiveTriggerWebhookResponse;
use Google\Service\CloudBuild\RepoSource;


class ProjectsTriggers extends \Google\Service\Resource
{
  
  public function create($projectId, BuildTrigger $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], BuildTrigger::class);
  }
  
  public function delete($projectId, $triggerId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'triggerId' => $triggerId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], CloudbuildEmpty::class);
  }
  
  public function get($projectId, $triggerId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'triggerId' => $triggerId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BuildTrigger::class);
  }
  
  public function listProjectsTriggers($projectId, $optParams = [])
  {
    $params = ['projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBuildTriggersResponse::class);
  }
  
  public function patch($projectId, $triggerId, BuildTrigger $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'triggerId' => $triggerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], BuildTrigger::class);
  }
  
  public function run($projectId, $triggerId, RepoSource $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'triggerId' => $triggerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('run', [$params], Operation::class);
  }
  
  public function webhook($projectId, $trigger, HttpBody $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'trigger' => $trigger, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('webhook', [$params], ReceiveTriggerWebhookResponse::class);
  }
}


class_alias(ProjectsTriggers::class, 'Google_Service_CloudBuild_Resource_ProjectsTriggers');
