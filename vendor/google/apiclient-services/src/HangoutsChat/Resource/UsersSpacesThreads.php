<?php


namespace Google\Service\HangoutsChat\Resource;

use Google\Service\HangoutsChat\ThreadReadState;


class UsersSpacesThreads extends \Google\Service\Resource
{
  
  public function getThreadReadState($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getThreadReadState', [$params], ThreadReadState::class);
  }
}


class_alias(UsersSpacesThreads::class, 'Google_Service_HangoutsChat_Resource_UsersSpacesThreads');
