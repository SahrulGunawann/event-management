<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\BusinessMessagesLink;
use Google\Service\ShoppingContent\ListBusinessMessagesLinksResponse;


class AccountsBusinessmessageslinks extends \Google\Service\Resource
{
  
  public function create($accountId, BusinessMessagesLink $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], BusinessMessagesLink::class);
  }
  
  public function delete($accountId, $businessMessagesLinkId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'businessMessagesLinkId' => $businessMessagesLinkId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($accountId, $businessMessagesLinkId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'businessMessagesLinkId' => $businessMessagesLinkId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BusinessMessagesLink::class);
  }
  
  public function listAccountsBusinessmessageslinks($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBusinessMessagesLinksResponse::class);
  }
}


class_alias(AccountsBusinessmessageslinks::class, 'Google_Service_ShoppingContent_Resource_AccountsBusinessmessageslinks');
