<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListCreativeStatusBreakdownByDetailResponse;


class BuyersFilterSetsFilteredBidsDetails extends \Google\Service\Resource
{
  
  public function listBuyersFilterSetsFilteredBidsDetails($filterSetName, $creativeStatusId, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName, 'creativeStatusId' => $creativeStatusId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCreativeStatusBreakdownByDetailResponse::class);
  }
}


class_alias(BuyersFilterSetsFilteredBidsDetails::class, 'Google_Service_AdExchangeBuyerII_Resource_BuyersFilterSetsFilteredBidsDetails');
