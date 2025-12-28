<?php


namespace Google\Service\MyBusinessAccountManagement\Resource;

use Google\Service\MyBusinessAccountManagement\AcceptInvitationRequest;
use Google\Service\MyBusinessAccountManagement\DeclineInvitationRequest;
use Google\Service\MyBusinessAccountManagement\ListInvitationsResponse;
use Google\Service\MyBusinessAccountManagement\MybusinessaccountmanagementEmpty;


class AccountsInvitations extends \Google\Service\Resource
{
  
  public function accept($name, AcceptInvitationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('accept', [$params], MybusinessaccountmanagementEmpty::class);
  }
  
  public function decline($name, DeclineInvitationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('decline', [$params], MybusinessaccountmanagementEmpty::class);
  }
  
  public function listAccountsInvitations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInvitationsResponse::class);
  }
}


class_alias(AccountsInvitations::class, 'Google_Service_MyBusinessAccountManagement_Resource_AccountsInvitations');
