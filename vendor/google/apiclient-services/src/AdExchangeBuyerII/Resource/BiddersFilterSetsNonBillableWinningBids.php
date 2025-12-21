<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListNonBillableWinningBidsResponse;


class BiddersFilterSetsNonBillableWinningBids extends \Google\Service\Resource
{
  
  public function listBiddersFilterSetsNonBillableWinningBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNonBillableWinningBidsResponse::class);
  }
}


class_alias(BiddersFilterSetsNonBillableWinningBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersFilterSetsNonBillableWinningBids');
