<?php


namespace Google\Service\Vault\Resource;

use Google\Service\Vault\HeldAccount;
use Google\Service\Vault\ListHeldAccountsResponse;
use Google\Service\Vault\VaultEmpty;


class MattersHoldsAccounts extends \Google\Service\Resource
{
  
  public function create($matterId, $holdId, HeldAccount $postBody, $optParams = [])
  {
    $params = ['matterId' => $matterId, 'holdId' => $holdId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], HeldAccount::class);
  }
  
  public function delete($matterId, $holdId, $accountId, $optParams = [])
  {
    $params = ['matterId' => $matterId, 'holdId' => $holdId, 'accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], VaultEmpty::class);
  }
  
  public function listMattersHoldsAccounts($matterId, $holdId, $optParams = [])
  {
    $params = ['matterId' => $matterId, 'holdId' => $holdId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListHeldAccountsResponse::class);
  }
}


class_alias(MattersHoldsAccounts::class, 'Google_Service_Vault_Resource_MattersHoldsAccounts');
