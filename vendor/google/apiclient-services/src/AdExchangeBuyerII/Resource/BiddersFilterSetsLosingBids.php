<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListLosingBidsResponse;


class BiddersFilterSetsLosingBids extends \Google\Service\Resource
{
  
  public function listBiddersFilterSetsLosingBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLosingBidsResponse::class);
  }
}


class_alias(BiddersFilterSetsLosingBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersFilterSetsLosingBids');
