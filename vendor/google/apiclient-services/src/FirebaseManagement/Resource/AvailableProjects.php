<?php


namespace Google\Service\FirebaseManagement\Resource;

use Google\Service\FirebaseManagement\ListAvailableProjectsResponse;


class AvailableProjects extends \Google\Service\Resource
{
  
  public function listAvailableProjects($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAvailableProjectsResponse::class);
  }
}


class_alias(AvailableProjects::class, 'Google_Service_FirebaseManagement_Resource_AvailableProjects');
