<?php


namespace Google\Service\CloudOSLogin\Resource;

use Google\Service\CloudOSLogin\ImportSshPublicKeyResponse;
use Google\Service\CloudOSLogin\LoginProfile;
use Google\Service\CloudOSLogin\SshPublicKey;


class Users extends \Google\Service\Resource
{
  
  public function getLoginProfile($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getLoginProfile', [$params], LoginProfile::class);
  }
  
  public function importSshPublicKey($parent, SshPublicKey $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('importSshPublicKey', [$params], ImportSshPublicKeyResponse::class);
  }
}


class_alias(Users::class, 'Google_Service_CloudOSLogin_Resource_Users');
