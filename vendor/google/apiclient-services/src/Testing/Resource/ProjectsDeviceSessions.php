<?php


namespace Google\Service\Testing\Resource;

use Google\Service\Testing\CancelDeviceSessionRequest;
use Google\Service\Testing\DeviceSession;
use Google\Service\Testing\ListDeviceSessionsResponse;
use Google\Service\Testing\TestingEmpty;


class ProjectsDeviceSessions extends \Google\Service\Resource
{
  
  public function cancel($name, CancelDeviceSessionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], TestingEmpty::class);
  }
  
  public function create($parent, DeviceSession $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], DeviceSession::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DeviceSession::class);
  }
  
  public function listProjectsDeviceSessions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDeviceSessionsResponse::class);
  }
  
  public function patch($name, DeviceSession $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], DeviceSession::class);
  }
}


class_alias(ProjectsDeviceSessions::class, 'Google_Service_Testing_Resource_ProjectsDeviceSessions');
