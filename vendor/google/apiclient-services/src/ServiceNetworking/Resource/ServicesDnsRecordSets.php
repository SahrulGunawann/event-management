<?php


namespace Google\Service\ServiceNetworking\Resource;

use Google\Service\ServiceNetworking\AddDnsRecordSetRequest;
use Google\Service\ServiceNetworking\DnsRecordSet;
use Google\Service\ServiceNetworking\ListDnsRecordSetsResponse;
use Google\Service\ServiceNetworking\Operation;
use Google\Service\ServiceNetworking\RemoveDnsRecordSetRequest;
use Google\Service\ServiceNetworking\UpdateDnsRecordSetRequest;


class ServicesDnsRecordSets extends \Google\Service\Resource
{
  
  public function add($parent, AddDnsRecordSetRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('add', [$params], Operation::class);
  }
  
  public function get($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DnsRecordSet::class);
  }
  
  public function listServicesDnsRecordSets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDnsRecordSetsResponse::class);
  }
  
  public function remove($parent, RemoveDnsRecordSetRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('remove', [$params], Operation::class);
  }
  
  public function update($parent, UpdateDnsRecordSetRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(ServicesDnsRecordSets::class, 'Google_Service_ServiceNetworking_Resource_ServicesDnsRecordSets');
