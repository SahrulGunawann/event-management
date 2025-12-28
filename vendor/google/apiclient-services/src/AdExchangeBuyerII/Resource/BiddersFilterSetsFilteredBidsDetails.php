<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListCreativeStatusBreakdownByDetailResponse;


class BiddersFilterSetsFilteredBidsDetails extends \Google\Service\Resource
{
  
  public function listBiddersFilterSetsFilteredBidsDetails($filterSetName, $creativeStatusId, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName, 'creativeStatusId' => $creativeStatusId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCreativeStatusBreakdownByDetailResponse::class);
  }
}


class_alias(BiddersFilterSetsFilteredBidsDetails::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersFilterSetsFilteredBidsDetails');
