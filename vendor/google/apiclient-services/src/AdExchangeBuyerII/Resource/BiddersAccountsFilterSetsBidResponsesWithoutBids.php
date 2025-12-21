<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListBidResponsesWithoutBidsResponse;


class BiddersAccountsFilterSetsBidResponsesWithoutBids extends \Google\Service\Resource
{
  
  public function listBiddersAccountsFilterSetsBidResponsesWithoutBids($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBidResponsesWithoutBidsResponse::class);
  }
}


class_alias(BiddersAccountsFilterSetsBidResponsesWithoutBids::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersAccountsFilterSetsBidResponsesWithoutBids');
