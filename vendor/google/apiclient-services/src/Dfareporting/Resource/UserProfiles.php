<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\UserProfile;
use Google\Service\Dfareporting\UserProfileList;


class UserProfiles extends \Google\Service\Resource
{
  
  public function get($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UserProfile::class);
  }
  
  public function listUserProfiles($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], UserProfileList::class);
  }
}


class_alias(UserProfiles::class, 'Google_Service_Dfareporting_Resource_UserProfiles');
