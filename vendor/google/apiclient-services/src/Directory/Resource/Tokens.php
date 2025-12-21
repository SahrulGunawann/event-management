<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Token;
use Google\Service\Directory\Tokens as TokensModel;


class Tokens extends \Google\Service\Resource
{
  
  public function delete($userKey, $clientId, $optParams = [])
  {
    $params = ['userKey' => $userKey, 'clientId' => $clientId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($userKey, $clientId, $optParams = [])
  {
    $params = ['userKey' => $userKey, 'clientId' => $clientId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Token::class);
  }
  
  public function listTokens($userKey, $optParams = [])
  {
    $params = ['userKey' => $userKey];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TokensModel::class);
  }
}


class_alias(Tokens::class, 'Google_Service_Directory_Resource_Tokens');
