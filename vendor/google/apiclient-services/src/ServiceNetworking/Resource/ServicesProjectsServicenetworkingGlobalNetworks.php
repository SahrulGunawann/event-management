<?php


namespace Google\Service\ServiceNetworking\Resource;

use Google\Service\ServiceNetworking\ConsumerConfig;
use Google\Service\ServiceNetworking\Operation;
use Google\Service\ServiceNetworking\UpdateConsumerConfigRequest;
use Google\Service\ServiceNetworking\VpcServiceControls;


class ServicesProjectsServicenetworkingGlobalNetworks extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ConsumerConfig::class);
  }
  
  public function getVpcServiceControls($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getVpcServiceControls', [$params], VpcServiceControls::class);
  }
  
  public function updateConsumerConfig($parent, UpdateConsumerConfigRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateConsumerConfig', [$params], Operation::class);
  }
}


class_alias(ServicesProjectsServicenetworkingGlobalNetworks::class, 'Google_Service_ServiceNetworking_Resource_ServicesProjectsServicenetworkingGlobalNetworks');
