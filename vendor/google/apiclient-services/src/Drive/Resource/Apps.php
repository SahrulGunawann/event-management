<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\App;
use Google\Service\Drive\AppList;


class Apps extends \Google\Service\Resource
{
  
  public function get($appId, $optParams = [])
  {
    $params = ['appId' => $appId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], App::class);
  }
  
  public function listApps($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AppList::class);
  }
}


class_alias(Apps::class, 'Google_Service_Drive_Resource_Apps');
