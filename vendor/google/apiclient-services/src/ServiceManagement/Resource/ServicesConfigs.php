<?php


namespace Google\Service\ServiceManagement\Resource;

use Google\Service\ServiceManagement\ListServiceConfigsResponse;
use Google\Service\ServiceManagement\Operation;
use Google\Service\ServiceManagement\Service;
use Google\Service\ServiceManagement\SubmitConfigSourceRequest;


class ServicesConfigs extends \Google\Service\Resource
{
  
  public function create($serviceName, Service $postBody, $optParams = [])
  {
    $params = ['serviceName' => $serviceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Service::class);
  }
  
  public function get($serviceName, $configId, $optParams = [])
  {
    $params = ['serviceName' => $serviceName, 'configId' => $configId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Service::class);
  }
  
  public function listServicesConfigs($serviceName, $optParams = [])
  {
    $params = ['serviceName' => $serviceName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListServiceConfigsResponse::class);
  }
  
  public function submit($serviceName, SubmitConfigSourceRequest $postBody, $optParams = [])
  {
    $params = ['serviceName' => $serviceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('submit', [$params], Operation::class);
  }
}


class_alias(ServicesConfigs::class, 'Google_Service_ServiceManagement_Resource_ServicesConfigs');
