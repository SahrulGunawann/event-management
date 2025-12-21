<?php


namespace Google\Service\ServiceNetworking\Resource;

use Google\Service\ServiceNetworking\DnsRecordSet;


class ServicesDnsRecordSet extends \Google\Service\Resource
{
  
  public function get($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DnsRecordSet::class);
  }
}


class_alias(ServicesDnsRecordSet::class, 'Google_Service_ServiceNetworking_Resource_ServicesDnsRecordSet');
