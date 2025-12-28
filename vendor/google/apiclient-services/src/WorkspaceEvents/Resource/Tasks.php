<?php


namespace Google\Service\WorkspaceEvents\Resource;

use Google\Service\WorkspaceEvents\CancelTaskRequest;
use Google\Service\WorkspaceEvents\StreamResponse;
use Google\Service\WorkspaceEvents\Task;


class Tasks extends \Google\Service\Resource
{
  
  public function cancel($name, CancelTaskRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], Task::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Task::class);
  }
  
  public function subscribe($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('subscribe', [$params], StreamResponse::class);
  }
}


class_alias(Tasks::class, 'Google_Service_WorkspaceEvents_Resource_Tasks');
