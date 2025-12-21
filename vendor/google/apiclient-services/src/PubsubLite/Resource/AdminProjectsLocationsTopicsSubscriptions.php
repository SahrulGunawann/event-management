<?php


namespace Google\Service\PubsubLite\Resource;

use Google\Service\PubsubLite\ListTopicSubscriptionsResponse;


class AdminProjectsLocationsTopicsSubscriptions extends \Google\Service\Resource
{
  
  public function listAdminProjectsLocationsTopicsSubscriptions($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTopicSubscriptionsResponse::class);
  }
}


class_alias(AdminProjectsLocationsTopicsSubscriptions::class, 'Google_Service_PubsubLite_Resource_AdminProjectsLocationsTopicsSubscriptions');
