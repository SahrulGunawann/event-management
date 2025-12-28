<?php


namespace Google\Service\Appengine\Resource;

use Google\Service\Appengine\Application;
use Google\Service\Appengine\ListRuntimesResponse;
use Google\Service\Appengine\Operation;
use Google\Service\Appengine\RepairApplicationRequest;


class Apps extends \Google\Service\Resource
{
  
  public function create(Application $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function get($appsId, $optParams = [])
  {
    $params = ['appsId' => $appsId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Application::class);
  }
  
  public function listRuntimes($appsId, $optParams = [])
  {
    $params = ['appsId' => $appsId];
    $params = array_merge($params, $optParams);
    return $this->call('listRuntimes', [$params], ListRuntimesResponse::class);
  }
  
  public function patch($appsId, Application $postBody, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function repair($appsId, RepairApplicationRequest $postBody, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('repair', [$params], Operation::class);
  }
}


class_alias(Apps::class, 'Google_Service_Appengine_Resource_Apps');
