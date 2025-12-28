<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListBidMetricsResponse;


class BiddersFilterSetsBidMetrics extends \Google\Service\Resource
{
  
  public function listBiddersFilterSetsBidMetrics($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBidMetricsResponse::class);
  }
}


class_alias(BiddersFilterSetsBidMetrics::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersFilterSetsBidMetrics');
