<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\Account;
use Google\Service\ShoppingContent\AccountsAuthInfoResponse;
use Google\Service\ShoppingContent\AccountsClaimWebsiteResponse;
use Google\Service\ShoppingContent\AccountsCustomBatchRequest;
use Google\Service\ShoppingContent\AccountsCustomBatchResponse;
use Google\Service\ShoppingContent\AccountsLinkRequest;
use Google\Service\ShoppingContent\AccountsLinkResponse;
use Google\Service\ShoppingContent\AccountsListLinksResponse;
use Google\Service\ShoppingContent\AccountsListResponse;
use Google\Service\ShoppingContent\AccountsUpdateLabelsRequest;
use Google\Service\ShoppingContent\AccountsUpdateLabelsResponse;
use Google\Service\ShoppingContent\RequestPhoneVerificationRequest;
use Google\Service\ShoppingContent\RequestPhoneVerificationResponse;
use Google\Service\ShoppingContent\VerifyPhoneNumberRequest;
use Google\Service\ShoppingContent\VerifyPhoneNumberResponse;


class Accounts extends \Google\Service\Resource
{
  
  public function authinfo($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('authinfo', [$params], AccountsAuthInfoResponse::class);
  }
  
  public function claimwebsite($merchantId, $accountId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('claimwebsite', [$params], AccountsClaimWebsiteResponse::class);
  }
  
  public function custombatch(AccountsCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], AccountsCustomBatchResponse::class);
  }
  
  public function delete($merchantId, $accountId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($merchantId, $accountId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Account::class);
  }
  
  public function insert($merchantId, Account $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Account::class);
  }
  
  public function link($merchantId, $accountId, AccountsLinkRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('link', [$params], AccountsLinkResponse::class);
  }
  
  public function listAccounts($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AccountsListResponse::class);
  }
  
  public function listlinks($merchantId, $accountId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('listlinks', [$params], AccountsListLinksResponse::class);
  }
  
  public function requestphoneverification($merchantId, $accountId, RequestPhoneVerificationRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('requestphoneverification', [$params], RequestPhoneVerificationResponse::class);
  }
  
  public function update($merchantId, $accountId, Account $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Account::class);
  }
  
  public function updatelabels($merchantId, $accountId, AccountsUpdateLabelsRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updatelabels', [$params], AccountsUpdateLabelsResponse::class);
  }
  
  public function verifyphonenumber($merchantId, $accountId, VerifyPhoneNumberRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('verifyphonenumber', [$params], VerifyPhoneNumberResponse::class);
  }
}


class_alias(Accounts::class, 'Google_Service_ShoppingContent_Resource_Accounts');
