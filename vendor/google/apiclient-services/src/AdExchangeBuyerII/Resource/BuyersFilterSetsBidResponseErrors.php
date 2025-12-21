<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListBidResponseErrorsResponse;


class BuyersFilterSetsBidResponseErrors extends \Google\Service\Resource
{
  
  public function listBuyersFilterSetsBidResponseErrors($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBidResponseErrorsResponse::class);
  }
}


class_alias(BuyersFilterSetsBidResponseErrors::class, 'Google_Service_AdExchangeBuyerII_Resource_BuyersFilterSetsBidResponseErrors');
