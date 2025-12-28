<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListBidResponseErrorsResponse;


class BiddersAccountsFilterSetsBidResponseErrors extends \Google\Service\Resource
{
  
  public function listBiddersAccountsFilterSetsBidResponseErrors($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBidResponseErrorsResponse::class);
  }
}


class_alias(BiddersAccountsFilterSetsBidResponseErrors::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersAccountsFilterSetsBidResponseErrors');
