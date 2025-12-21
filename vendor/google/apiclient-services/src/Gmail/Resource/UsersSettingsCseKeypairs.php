<?php


namespace Google\Service\Gmail\Resource;

use Google\Service\Gmail\CseKeyPair;
use Google\Service\Gmail\DisableCseKeyPairRequest;
use Google\Service\Gmail\EnableCseKeyPairRequest;
use Google\Service\Gmail\ListCseKeyPairsResponse;
use Google\Service\Gmail\ObliterateCseKeyPairRequest;


class UsersSettingsCseKeypairs extends \Google\Service\Resource
{
  
  public function create($userId, CseKeyPair $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CseKeyPair::class);
  }
  
  public function disable($userId, $keyPairId, DisableCseKeyPairRequest $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'keyPairId' => $keyPairId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('disable', [$params], CseKeyPair::class);
  }
  
  public function enable($userId, $keyPairId, EnableCseKeyPairRequest $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'keyPairId' => $keyPairId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('enable', [$params], CseKeyPair::class);
  }
  
  public function get($userId, $keyPairId, $optParams = [])
  {
    $params = ['userId' => $userId, 'keyPairId' => $keyPairId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CseKeyPair::class);
  }
  
  public function listUsersSettingsCseKeypairs($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCseKeyPairsResponse::class);
  }
  
  public function obliterate($userId, $keyPairId, ObliterateCseKeyPairRequest $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'keyPairId' => $keyPairId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('obliterate', [$params]);
  }
}


class_alias(UsersSettingsCseKeypairs::class, 'Google_Service_Gmail_Resource_UsersSettingsCseKeypairs');
