<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\UserPhoto;


class UsersPhotos extends \Google\Service\Resource
{
  
  public function delete($userKey, $optParams = [])
  {
    $params = ['userKey' => $userKey];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($userKey, $optParams = [])
  {
    $params = ['userKey' => $userKey];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UserPhoto::class);
  }
  
  public function patch($userKey, UserPhoto $postBody, $optParams = [])
  {
    $params = ['userKey' => $userKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], UserPhoto::class);
  }
  
  public function update($userKey, UserPhoto $postBody, $optParams = [])
  {
    $params = ['userKey' => $userKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], UserPhoto::class);
  }
}


class_alias(UsersPhotos::class, 'Google_Service_Directory_Resource_UsersPhotos');
