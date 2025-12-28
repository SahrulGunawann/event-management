<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\ActivityListResponse;


class Activities extends \Google\Service\Resource
{
  
  public function listActivities($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ActivityListResponse::class);
  }
}


class_alias(Activities::class, 'Google_Service_YouTube_Resource_Activities');
