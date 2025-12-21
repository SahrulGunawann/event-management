<?php


namespace Google\Service\CloudOSLogin\Resource;

use Google\Service\CloudOSLogin\SshPublicKey;


class UsersSshPublicKey extends \Google\Service\Resource
{
  
  public function create($parent, SshPublicKey $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], SshPublicKey::class);
  }
}


class_alias(UsersSshPublicKey::class, 'Google_Service_CloudOSLogin_Resource_UsersSshPublicKey');
