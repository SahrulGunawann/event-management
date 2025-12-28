<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListNonBillableWinningBidsResponse;


class BiddersAccountsFilterSetsNonBillableWinningBids extends \Google\Service\Resource
{
  
  public function listBiddersAccountsFilterSetsNonBillableWinningBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNonBillableWinningBidsResponse::class);
  }
}


class_alias(BiddersAccountsFilterSetsNonBillableWinningBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersAccountsFilterSetsNonBillableWinningBids');
