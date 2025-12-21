<?php


namespace Google\Service\CloudOSLogin\Resource;

use Google\Service\CloudOSLogin\OsloginEmpty;
use Google\Service\CloudOSLogin\PosixAccount;
use Google\Service\CloudOSLogin\ProvisionPosixAccountRequest;


class UsersProjects extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], OsloginEmpty::class);
  }
  
  public function provisionPosixAccount($name, ProvisionPosixAccountRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('provisionPosixAccount', [$params], PosixAccount::class);
  }
}


class_alias(UsersProjects::class, 'Google_Service_CloudOSLogin_Resource_UsersProjects');
