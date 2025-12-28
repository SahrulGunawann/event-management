<?php


namespace Google\Service\ServiceManagement\Resource;

use Google\Service\ServiceManagement\ListServiceRolloutsResponse;
use Google\Service\ServiceManagement\Operation;
use Google\Service\ServiceManagement\Rollout;


class ServicesRollouts extends \Google\Service\Resource
{
  
  public function create($serviceName, Rollout $postBody, $optParams = [])
  {
    $params = ['serviceName' => $serviceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function get($serviceName, $rolloutId, $optParams = [])
  {
    $params = ['serviceName' => $serviceName, 'rolloutId' => $rolloutId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Rollout::class);
  }
  
  public function listServicesRollouts($serviceName, $optParams = [])
  {
    $params = ['serviceName' => $serviceName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListServiceRolloutsResponse::class);
  }
}


class_alias(ServicesRollouts::class, 'Google_Service_ServiceManagement_Resource_ServicesRollouts');
