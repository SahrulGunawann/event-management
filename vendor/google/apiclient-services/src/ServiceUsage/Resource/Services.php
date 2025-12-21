<?php


namespace Google\Service\ServiceUsage\Resource;

use Google\Service\ServiceUsage\BatchEnableServicesRequest;
use Google\Service\ServiceUsage\BatchGetServicesResponse;
use Google\Service\ServiceUsage\DisableServiceRequest;
use Google\Service\ServiceUsage\EnableServiceRequest;
use Google\Service\ServiceUsage\GoogleApiServiceusageV1Service;
use Google\Service\ServiceUsage\ListServicesResponse;
use Google\Service\ServiceUsage\Operation;


class Services extends \Google\Service\Resource
{
  
  public function batchEnable($parent, BatchEnableServicesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchEnable', [$params], Operation::class);
  }
  
  public function batchGet($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('batchGet', [$params], BatchGetServicesResponse::class);
  }
  
  public function disable($name, DisableServiceRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('disable', [$params], Operation::class);
  }
  
  public function enable($name, EnableServiceRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('enable', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleApiServiceusageV1Service::class);
  }
  
  public function listServices($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListServicesResponse::class);
  }
}


class_alias(Services::class, 'Google_Service_ServiceUsage_Resource_Services');
