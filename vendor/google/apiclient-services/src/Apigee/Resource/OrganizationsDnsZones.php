<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1DnsZone;
use Google\Service\Apigee\GoogleCloudApigeeV1ListDnsZonesResponse;
use Google\Service\Apigee\GoogleLongrunningOperation;


class OrganizationsDnsZones extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApigeeV1DnsZone $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApigeeV1DnsZone::class);
  }
  
  public function listOrganizationsDnsZones($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListDnsZonesResponse::class);
  }
}


class_alias(OrganizationsDnsZones::class, 'Google_Service_Apigee_Resource_OrganizationsDnsZones');
