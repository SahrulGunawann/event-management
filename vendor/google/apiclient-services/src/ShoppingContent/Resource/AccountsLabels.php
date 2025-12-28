<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\AccountLabel;
use Google\Service\ShoppingContent\ListAccountLabelsResponse;


class AccountsLabels extends \Google\Service\Resource
{
  
  public function create($accountId, AccountLabel $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AccountLabel::class);
  }
  
  public function delete($accountId, $labelId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'labelId' => $labelId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function listAccountsLabels($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAccountLabelsResponse::class);
  }
  
  public function patch($accountId, $labelId, AccountLabel $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'labelId' => $labelId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AccountLabel::class);
  }
}


class_alias(AccountsLabels::class, 'Google_Service_ShoppingContent_Resource_AccountsLabels');
