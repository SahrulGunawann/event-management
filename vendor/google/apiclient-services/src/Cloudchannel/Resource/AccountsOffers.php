<?php


namespace Google\Service\Cloudchannel\Resource;

use Google\Service\Cloudchannel\GoogleCloudChannelV1ListOffersResponse;


class AccountsOffers extends \Google\Service\Resource
{
  
  public function listAccountsOffers($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudChannelV1ListOffersResponse::class);
  }
}


class_alias(AccountsOffers::class, 'Google_Service_Cloudchannel_Resource_AccountsOffers');
