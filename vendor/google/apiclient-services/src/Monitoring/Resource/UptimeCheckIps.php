<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\ListUptimeCheckIpsResponse;


class UptimeCheckIps extends \Google\Service\Resource
{
  
  public function listUptimeCheckIps($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListUptimeCheckIpsResponse::class);
  }
}


class_alias(UptimeCheckIps::class, 'Google_Service_Monitoring_Resource_UptimeCheckIps');
