<?php


namespace Google\Service\ServiceNetworking\Resource;

use Google\Service\ServiceNetworking\GetDnsZoneResponse;


class ServicesDnsZonesDnsZone extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GetDnsZoneResponse::class);
  }
}


class_alias(ServicesDnsZonesDnsZone::class, 'Google_Service_ServiceNetworking_Resource_ServicesDnsZonesDnsZone');
