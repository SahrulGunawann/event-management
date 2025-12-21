<?php


namespace Google\Service\Dns\Resource;

use Google\Service\Dns\DnsKey;
use Google\Service\Dns\DnsKeysListResponse;


class DnsKeys extends \Google\Service\Resource
{
  
  public function get($project, $managedZone, $dnsKeyId, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone, 'dnsKeyId' => $dnsKeyId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DnsKey::class);
  }
  
  public function listDnsKeys($project, $managedZone, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], DnsKeysListResponse::class);
  }
}


class_alias(DnsKeys::class, 'Google_Service_Dns_Resource_DnsKeys');
