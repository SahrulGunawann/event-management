<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListNonBillableWinningBidsResponse;


class BuyersFilterSetsNonBillableWinningBids extends \Google\Service\Resource
{
  
  public function listBuyersFilterSetsNonBillableWinningBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNonBillableWinningBidsResponse::class);
  }
}


class_alias(BuyersFilterSetsNonBillableWinningBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BuyersFilterSetsNonBillableWinningBids');
