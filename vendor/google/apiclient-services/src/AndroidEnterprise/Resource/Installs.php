<?php


namespace Google\Service\AndroidEnterprise\Resource;

use Google\Service\AndroidEnterprise\Install;
use Google\Service\AndroidEnterprise\InstallsListResponse;


class Installs extends \Google\Service\Resource
{
  
  public function delete($enterpriseId, $userId, $deviceId, $installId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'userId' => $userId, 'deviceId' => $deviceId, 'installId' => $installId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($enterpriseId, $userId, $deviceId, $installId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'userId' => $userId, 'deviceId' => $deviceId, 'installId' => $installId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Install::class);
  }
  
  public function listInstalls($enterpriseId, $userId, $deviceId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'userId' => $userId, 'deviceId' => $deviceId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InstallsListResponse::class);
  }
  
  public function update($enterpriseId, $userId, $deviceId, $installId, Install $postBody, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'userId' => $userId, 'deviceId' => $deviceId, 'installId' => $installId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Install::class);
  }
}


class_alias(Installs::class, 'Google_Service_AndroidEnterprise_Resource_Installs');
