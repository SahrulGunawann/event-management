<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListFilteredBidRequestsResponse;


class BuyersFilterSetsFilteredBidRequests extends \Google\Service\Resource
{
  
  public function listBuyersFilterSetsFilteredBidRequests($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFilteredBidRequestsResponse::class);
  }
}


class_alias(BuyersFilterSetsFilteredBidRequests::class, 'Google_Service_AdExchangeBuyerII_Resource_BuyersFilterSetsFilteredBidRequests');
