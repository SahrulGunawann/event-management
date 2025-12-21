<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Role;
use Google\Service\Directory\Roles as RolesModel;


class Roles extends \Google\Service\Resource
{
  
  public function delete($customer, $roleId, $optParams = [])
  {
    $params = ['customer' => $customer, 'roleId' => $roleId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($customer, $roleId, $optParams = [])
  {
    $params = ['customer' => $customer, 'roleId' => $roleId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Role::class);
  }
  
  public function insert($customer, Role $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Role::class);
  }
  
  public function listRoles($customer, $optParams = [])
  {
    $params = ['customer' => $customer];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], RolesModel::class);
  }
  
  public function patch($customer, $roleId, Role $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'roleId' => $roleId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Role::class);
  }
  
  public function update($customer, $roleId, Role $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'roleId' => $roleId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Role::class);
  }
}


class_alias(Roles::class, 'Google_Service_Directory_Resource_Roles');
