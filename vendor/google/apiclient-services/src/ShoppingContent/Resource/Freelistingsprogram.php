<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\FreeListingsProgramStatus;
use Google\Service\ShoppingContent\RequestReviewFreeListingsRequest;


class Freelistingsprogram extends \Google\Service\Resource
{
  
  public function get($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FreeListingsProgramStatus::class);
  }
  
  public function requestreview($merchantId, RequestReviewFreeListingsRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('requestreview', [$params]);
  }
}


class_alias(Freelistingsprogram::class, 'Google_Service_ShoppingContent_Resource_Freelistingsprogram');
