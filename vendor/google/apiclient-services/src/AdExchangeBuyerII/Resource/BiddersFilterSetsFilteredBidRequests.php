<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListFilteredBidRequestsResponse;


class BiddersFilterSetsFilteredBidRequests extends \Google\Service\Resource
{
  
  public function listBiddersFilterSetsFilteredBidRequests($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFilteredBidRequestsResponse::class);
  }
}


class_alias(BiddersFilterSetsFilteredBidRequests::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersFilterSetsFilteredBidRequests');
