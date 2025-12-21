<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListLosingBidsResponse;


class BuyersFilterSetsLosingBids extends \Google\Service\Resource
{
  
  public function listBuyersFilterSetsLosingBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLosingBidsResponse::class);
  }
}


class_alias(BuyersFilterSetsLosingBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BuyersFilterSetsLosingBids');
