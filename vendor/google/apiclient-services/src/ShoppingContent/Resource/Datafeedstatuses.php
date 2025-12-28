<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\DatafeedStatus;
use Google\Service\ShoppingContent\DatafeedstatusesCustomBatchRequest;
use Google\Service\ShoppingContent\DatafeedstatusesCustomBatchResponse;
use Google\Service\ShoppingContent\DatafeedstatusesListResponse;


class Datafeedstatuses extends \Google\Service\Resource
{
  
  public function custombatch(DatafeedstatusesCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], DatafeedstatusesCustomBatchResponse::class);
  }
  
  public function get($merchantId, $datafeedId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'datafeedId' => $datafeedId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DatafeedStatus::class);
  }
  
  public function listDatafeedstatuses($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], DatafeedstatusesListResponse::class);
  }
}


class_alias(Datafeedstatuses::class, 'Google_Service_ShoppingContent_Resource_Datafeedstatuses');
