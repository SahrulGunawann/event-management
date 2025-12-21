<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListPublisherProfilesResponse;
use Google\Service\AdExchangeBuyerII\PublisherProfile;


class AccountsPublisherProfiles extends \Google\Service\Resource
{
  
  public function get($accountId, $publisherProfileId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'publisherProfileId' => $publisherProfileId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PublisherProfile::class);
  }
  
  public function listAccountsPublisherProfiles($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPublisherProfilesResponse::class);
  }
}


class_alias(AccountsPublisherProfiles::class, 'Google_Service_AdExchangeBuyerII_Resource_AccountsPublisherProfiles');
