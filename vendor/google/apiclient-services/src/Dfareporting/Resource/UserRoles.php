<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\UserRole;
use Google\Service\Dfareporting\UserRolesListResponse;


class UserRoles extends \Google\Service\Resource
{
  
  public function delete($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UserRole::class);
  }
  
  public function insert($profileId, UserRole $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], UserRole::class);
  }
  
  public function listUserRoles($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], UserRolesListResponse::class);
  }
  
  public function patch($profileId, $id, UserRole $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], UserRole::class);
  }
  
  public function update($profileId, UserRole $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], UserRole::class);
  }
}


class_alias(UserRoles::class, 'Google_Service_Dfareporting_Resource_UserRoles');
