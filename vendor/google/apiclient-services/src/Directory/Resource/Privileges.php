<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Privileges as PrivilegesModel;


class Privileges extends \Google\Service\Resource
{
  
  public function listPrivileges($customer, $optParams = [])
  {
    $params = ['customer' => $customer];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PrivilegesModel::class);
  }
}


class_alias(Privileges::class, 'Google_Service_Directory_Resource_Privileges');
