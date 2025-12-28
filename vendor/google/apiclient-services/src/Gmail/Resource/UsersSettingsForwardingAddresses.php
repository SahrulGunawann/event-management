<?php


namespace Google\Service\Gmail\Resource;

use Google\Service\Gmail\ForwardingAddress;
use Google\Service\Gmail\ListForwardingAddressesResponse;


class UsersSettingsForwardingAddresses extends \Google\Service\Resource
{
  
  public function create($userId, ForwardingAddress $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ForwardingAddress::class);
  }
  
  public function delete($userId, $forwardingEmail, $optParams = [])
  {
    $params = ['userId' => $userId, 'forwardingEmail' => $forwardingEmail];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($userId, $forwardingEmail, $optParams = [])
  {
    $params = ['userId' => $userId, 'forwardingEmail' => $forwardingEmail];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ForwardingAddress::class);
  }
  
  public function listUsersSettingsForwardingAddresses($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListForwardingAddressesResponse::class);
  }
}


class_alias(UsersSettingsForwardingAddresses::class, 'Google_Service_Gmail_Resource_UsersSettingsForwardingAddresses');
