<?php


namespace Google\Service\HangoutsChat\Resource;

use Google\Service\HangoutsChat\SpaceNotificationSetting;


class UsersSpacesSpaceNotificationSetting extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SpaceNotificationSetting::class);
  }
  
  public function patch($name, SpaceNotificationSetting $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], SpaceNotificationSetting::class);
  }
}


class_alias(UsersSpacesSpaceNotificationSetting::class, 'Google_Service_HangoutsChat_Resource_UsersSpacesSpaceNotificationSetting');
