<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListFilteredBidRequestsResponse;


class BiddersAccountsFilterSetsFilteredBidRequests extends \Google\Service\Resource
{
  
  public function listBiddersAccountsFilterSetsFilteredBidRequests($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFilteredBidRequestsResponse::class);
  }
}


class_alias(BiddersAccountsFilterSetsFilteredBidRequests::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersAccountsFilterSetsFilteredBidRequests');
