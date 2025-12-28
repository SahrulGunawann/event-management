<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListLosingBidsResponse;


class BiddersAccountsFilterSetsLosingBids extends \Google\Service\Resource
{
  
  public function listBiddersAccountsFilterSetsLosingBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLosingBidsResponse::class);
  }
}


class_alias(BiddersAccountsFilterSetsLosingBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersAccountsFilterSetsLosingBids');
