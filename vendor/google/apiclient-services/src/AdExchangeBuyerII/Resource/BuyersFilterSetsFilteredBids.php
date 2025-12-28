<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListFilteredBidsResponse;


class BuyersFilterSetsFilteredBids extends \Google\Service\Resource
{
  
  public function listBuyersFilterSetsFilteredBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFilteredBidsResponse::class);
  }
}


class_alias(BuyersFilterSetsFilteredBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BuyersFilterSetsFilteredBids');
