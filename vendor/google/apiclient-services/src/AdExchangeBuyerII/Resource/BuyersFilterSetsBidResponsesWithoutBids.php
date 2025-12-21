<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListBidResponsesWithoutBidsResponse;


class BuyersFilterSetsBidResponsesWithoutBids extends \Google\Service\Resource
{
  
  public function listBuyersFilterSetsBidResponsesWithoutBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBidResponsesWithoutBidsResponse::class);
  }
}


class_alias(BuyersFilterSetsBidResponsesWithoutBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BuyersFilterSetsBidResponsesWithoutBids');
