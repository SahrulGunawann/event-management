<?php


namespace Google\Service\FirebaseAppHosting\Resource;

use Google\Service\FirebaseAppHosting\Operation;
use Google\Service\FirebaseAppHosting\Traffic;


class ProjectsLocationsBackendsTraffic extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Traffic::class);
  }
  
  public function patch($name, Traffic $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsBackendsTraffic::class, 'Google_Service_FirebaseAppHosting_Resource_ProjectsLocationsBackendsTraffic');
