<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListFilteredBidsResponse;


class BiddersAccountsFilterSetsFilteredBids extends \Google\Service\Resource
{
  
  public function listBiddersAccountsFilterSetsFilteredBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFilteredBidsResponse::class);
  }
}


class_alias(BiddersAccountsFilterSetsFilteredBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersAccountsFilterSetsFilteredBids');
