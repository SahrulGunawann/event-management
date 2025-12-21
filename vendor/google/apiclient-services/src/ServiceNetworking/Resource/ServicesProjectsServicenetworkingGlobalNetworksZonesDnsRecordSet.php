<?php


namespace Google\Service\ServiceNetworking\Resource;

use Google\Service\ServiceNetworking\ListDnsRecordSetsResponse;


class ServicesProjectsServicenetworkingGlobalNetworksZonesDnsRecordSet extends \Google\Service\Resource
{
  
  public function lISTServicesProjectsServicenetworkingGlobalNetworksZonesDnsRecordSet($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('lIST', [$params], ListDnsRecordSetsResponse::class);
  }
}


class_alias(ServicesProjectsServicenetworkingGlobalNetworksZonesDnsRecordSet::class, 'Google_Service_ServiceNetworking_Resource_ServicesProjectsServicenetworkingGlobalNetworksZonesDnsRecordSet');
