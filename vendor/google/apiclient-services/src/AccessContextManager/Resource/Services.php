<?php


namespace Google\Service\AccessContextManager\Resource;

use Google\Service\AccessContextManager\ListSupportedServicesResponse;
use Google\Service\AccessContextManager\SupportedService;


class Services extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SupportedService::class);
  }
  
  public function listServices($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSupportedServicesResponse::class);
  }
}


class_alias(Services::class, 'Google_Service_AccessContextManager_Resource_Services');
