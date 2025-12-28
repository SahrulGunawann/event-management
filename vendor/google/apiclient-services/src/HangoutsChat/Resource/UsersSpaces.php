<?php


namespace Google\Service\HangoutsChat\Resource;

use Google\Service\HangoutsChat\SpaceReadState;


class UsersSpaces extends \Google\Service\Resource
{
  
  public function getSpaceReadState($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getSpaceReadState', [$params], SpaceReadState::class);
  }
  
  public function updateSpaceReadState($name, SpaceReadState $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateSpaceReadState', [$params], SpaceReadState::class);
  }
}


class_alias(UsersSpaces::class, 'Google_Service_HangoutsChat_Resource_UsersSpaces');
