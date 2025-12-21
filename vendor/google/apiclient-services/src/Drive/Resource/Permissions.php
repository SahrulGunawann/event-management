<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\Permission;
use Google\Service\Drive\PermissionList;


class Permissions extends \Google\Service\Resource
{
  
  public function create($fileId, Permission $postBody, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Permission::class);
  }
  
  public function delete($fileId, $permissionId, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'permissionId' => $permissionId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($fileId, $permissionId, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'permissionId' => $permissionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Permission::class);
  }
  
  public function listPermissions($fileId, $optParams = [])
  {
    $params = ['fileId' => $fileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PermissionList::class);
  }
  
  public function update($fileId, $permissionId, Permission $postBody, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'permissionId' => $permissionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Permission::class);
  }
}


class_alias(Permissions::class, 'Google_Service_Drive_Resource_Permissions');
