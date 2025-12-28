<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListMonitoredResourceDescriptorsResponse;


class MonitoredResourceDescriptors extends \Google\Service\Resource
{
  
  public function listMonitoredResourceDescriptors($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMonitoredResourceDescriptorsResponse::class);
  }
}


class_alias(MonitoredResourceDescriptors::class, 'Google_Service_Logging_Resource_MonitoredResourceDescriptors');
