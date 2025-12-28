<?php


namespace Google\Service\Appengine\Resource;

use Google\Service\Appengine\ListServicesResponse;
use Google\Service\Appengine\Operation;
use Google\Service\Appengine\Service;


class AppsServices extends \Google\Service\Resource
{
  
  public function delete($appsId, $servicesId, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'servicesId' => $servicesId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($appsId, $servicesId, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'servicesId' => $servicesId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Service::class);
  }
  
  public function listAppsServices($appsId, $optParams = [])
  {
    $params = ['appsId' => $appsId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListServicesResponse::class);
  }
  
  public function patch($appsId, $servicesId, Service $postBody, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'servicesId' => $servicesId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(AppsServices::class, 'Google_Service_Appengine_Resource_AppsServices');
