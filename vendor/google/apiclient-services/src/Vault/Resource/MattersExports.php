<?php


namespace Google\Service\Vault\Resource;

use Google\Service\Vault\Export;
use Google\Service\Vault\ListExportsResponse;
use Google\Service\Vault\VaultEmpty;


class MattersExports extends \Google\Service\Resource
{
  
  public function create($matterId, Export $postBody, $optParams = [])
  {
    $params = ['matterId' => $matterId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Export::class);
  }
  
  public function delete($matterId, $exportId, $optParams = [])
  {
    $params = ['matterId' => $matterId, 'exportId' => $exportId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], VaultEmpty::class);
  }
  
  public function get($matterId, $exportId, $optParams = [])
  {
    $params = ['matterId' => $matterId, 'exportId' => $exportId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Export::class);
  }
  
  public function listMattersExports($matterId, $optParams = [])
  {
    $params = ['matterId' => $matterId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListExportsResponse::class);
  }
}


class_alias(MattersExports::class, 'Google_Service_Vault_Resource_MattersExports');
