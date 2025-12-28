<?php


namespace Google\Service\ServiceNetworking\Resource;

use Google\Service\ServiceNetworking\AddDnsZoneRequest;
use Google\Service\ServiceNetworking\Operation;
use Google\Service\ServiceNetworking\RemoveDnsZoneRequest;


class ServicesDnsZones extends \Google\Service\Resource
{
  
  public function add($parent, AddDnsZoneRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('add', [$params], Operation::class);
  }
  
  public function remove($parent, RemoveDnsZoneRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('remove', [$params], Operation::class);
  }
}


class_alias(ServicesDnsZones::class, 'Google_Service_ServiceNetworking_Resource_ServicesDnsZones');
