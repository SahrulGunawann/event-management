<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListFilteredBidsResponse;


class BiddersFilterSetsFilteredBids extends \Google\Service\Resource
{
  
  public function listBiddersFilterSetsFilteredBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFilteredBidsResponse::class);
  }
}


class_alias(BiddersFilterSetsFilteredBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersFilterSetsFilteredBids');
