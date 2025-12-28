<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListBidMetricsResponse;


class BiddersAccountsFilterSetsBidMetrics extends \Google\Service\Resource
{
  
  public function listBiddersAccountsFilterSetsBidMetrics($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBidMetricsResponse::class);
  }
}


class_alias(BiddersAccountsFilterSetsBidMetrics::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersAccountsFilterSetsBidMetrics');
