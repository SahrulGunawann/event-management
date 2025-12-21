<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\ListNotificationChannelDescriptorsResponse;
use Google\Service\Monitoring\NotificationChannelDescriptor;


class ProjectsNotificationChannelDescriptors extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NotificationChannelDescriptor::class);
  }
  
  public function listProjectsNotificationChannelDescriptors($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNotificationChannelDescriptorsResponse::class);
  }
}


class_alias(ProjectsNotificationChannelDescriptors::class, 'Google_Service_Monitoring_Resource_ProjectsNotificationChannelDescriptors');
