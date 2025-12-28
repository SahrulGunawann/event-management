<?php


namespace Google\Service\AndroidEnterprise\Resource;

use Google\Service\AndroidEnterprise\ServiceAccountKey;
use Google\Service\AndroidEnterprise\ServiceAccountKeysListResponse;


class Serviceaccountkeys extends \Google\Service\Resource
{
  
  public function delete($enterpriseId, $keyId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'keyId' => $keyId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($enterpriseId, ServiceAccountKey $postBody, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], ServiceAccountKey::class);
  }
  
  public function listServiceaccountkeys($enterpriseId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ServiceAccountKeysListResponse::class);
  }
}


class_alias(Serviceaccountkeys::class, 'Google_Service_AndroidEnterprise_Resource_Serviceaccountkeys');
