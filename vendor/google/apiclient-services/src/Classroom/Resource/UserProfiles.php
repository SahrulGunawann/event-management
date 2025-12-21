<?php


namespace Google\Service\Classroom\Resource;

use Google\Service\Classroom\UserProfile;


class UserProfiles extends \Google\Service\Resource
{
  
  public function get($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UserProfile::class);
  }
}


class_alias(UserProfiles::class, 'Google_Service_Classroom_Resource_UserProfiles');
