<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListBidResponseErrorsResponse;


class BiddersFilterSetsBidResponseErrors extends \Google\Service\Resource
{
  
  public function listBiddersFilterSetsBidResponseErrors($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBidResponseErrorsResponse::class);
  }
}


class_alias(BiddersFilterSetsBidResponseErrors::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersFilterSetsBidResponseErrors');
