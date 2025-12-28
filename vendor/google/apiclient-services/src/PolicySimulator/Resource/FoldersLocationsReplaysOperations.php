<?php


namespace Google\Service\PolicySimulator\Resource;

use Google\Service\PolicySimulator\GoogleLongrunningListOperationsResponse;
use Google\Service\PolicySimulator\GoogleLongrunningOperation;


class FoldersLocationsReplaysOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listFoldersLocationsReplaysOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
}


class_alias(FoldersLocationsReplaysOperations::class, 'Google_Service_PolicySimulator_Resource_FoldersLocationsReplaysOperations');
