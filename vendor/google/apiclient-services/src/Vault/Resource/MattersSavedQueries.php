<?php


namespace Google\Service\Vault\Resource;

use Google\Service\Vault\ListSavedQueriesResponse;
use Google\Service\Vault\SavedQuery;
use Google\Service\Vault\VaultEmpty;


class MattersSavedQueries extends \Google\Service\Resource
{
  
  public function create($matterId, SavedQuery $postBody, $optParams = [])
  {
    $params = ['matterId' => $matterId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], SavedQuery::class);
  }
  
  public function delete($matterId, $savedQueryId, $optParams = [])
  {
    $params = ['matterId' => $matterId, 'savedQueryId' => $savedQueryId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], VaultEmpty::class);
  }
  
  public function get($matterId, $savedQueryId, $optParams = [])
  {
    $params = ['matterId' => $matterId, 'savedQueryId' => $savedQueryId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SavedQuery::class);
  }
  
  public function listMattersSavedQueries($matterId, $optParams = [])
  {
    $params = ['matterId' => $matterId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSavedQueriesResponse::class);
  }
}


class_alias(MattersSavedQueries::class, 'Google_Service_Vault_Resource_MattersSavedQueries');
