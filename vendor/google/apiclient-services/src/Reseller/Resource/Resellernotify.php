<?php


namespace Google\Service\Reseller\Resource;

use Google\Service\Reseller\ResellernotifyGetwatchdetailsResponse;
use Google\Service\Reseller\ResellernotifyResource;


class Resellernotify extends \Google\Service\Resource
{
  
  public function getwatchdetails($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getwatchdetails', [$params], ResellernotifyGetwatchdetailsResponse::class);
  }
  
  public function register($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('register', [$params], ResellernotifyResource::class);
  }
  
  public function unregister($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('unregister', [$params], ResellernotifyResource::class);
  }
}


class_alias(Resellernotify::class, 'Google_Service_Reseller_Resource_Resellernotify');
