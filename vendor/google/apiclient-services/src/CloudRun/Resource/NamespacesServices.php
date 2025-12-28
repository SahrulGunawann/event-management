<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\ListServicesResponse;
use Google\Service\CloudRun\Service;
use Google\Service\CloudRun\Status;


class NamespacesServices extends \Google\Service\Resource
{
  
  public function create($parent, Service $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Service::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Status::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Service::class);
  }
  
  public function listNamespacesServices($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListServicesResponse::class);
  }
  
  public function replaceService($name, Service $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('replaceService', [$params], Service::class);
  }
}


class_alias(NamespacesServices::class, 'Google_Service_CloudRun_Resource_NamespacesServices');
