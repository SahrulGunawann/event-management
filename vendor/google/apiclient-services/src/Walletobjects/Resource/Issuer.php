<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\Issuer as IssuerModel;
use Google\Service\Walletobjects\IssuerListResponse;


class Issuer extends \Google\Service\Resource
{
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], IssuerModel::class);
  }
  
  public function insert(IssuerModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], IssuerModel::class);
  }
  
  public function listIssuer($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], IssuerListResponse::class);
  }
  
  public function patch($resourceId, IssuerModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], IssuerModel::class);
  }
  
  public function update($resourceId, IssuerModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], IssuerModel::class);
  }
}


class_alias(Issuer::class, 'Google_Service_Walletobjects_Resource_Issuer');
