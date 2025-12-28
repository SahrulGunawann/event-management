<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Asp;
use Google\Service\Directory\Asps as AspsModel;


class Asps extends \Google\Service\Resource
{
  
  public function delete($userKey, $codeId, $optParams = [])
  {
    $params = ['userKey' => $userKey, 'codeId' => $codeId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($userKey, $codeId, $optParams = [])
  {
    $params = ['userKey' => $userKey, 'codeId' => $codeId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Asp::class);
  }
  
  public function listAsps($userKey, $optParams = [])
  {
    $params = ['userKey' => $userKey];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AspsModel::class);
  }
}


class_alias(Asps::class, 'Google_Service_Directory_Resource_Asps');
