<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\Datafeed;
use Google\Service\ShoppingContent\DatafeedsCustomBatchRequest;
use Google\Service\ShoppingContent\DatafeedsCustomBatchResponse;
use Google\Service\ShoppingContent\DatafeedsFetchNowResponse;
use Google\Service\ShoppingContent\DatafeedsListResponse;


class Datafeeds extends \Google\Service\Resource
{
  
  public function custombatch(DatafeedsCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], DatafeedsCustomBatchResponse::class);
  }
  
  public function delete($merchantId, $datafeedId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'datafeedId' => $datafeedId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function fetchnow($merchantId, $datafeedId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'datafeedId' => $datafeedId];
    $params = array_merge($params, $optParams);
    return $this->call('fetchnow', [$params], DatafeedsFetchNowResponse::class);
  }
  
  public function get($merchantId, $datafeedId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'datafeedId' => $datafeedId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Datafeed::class);
  }
  
  public function insert($merchantId, Datafeed $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Datafeed::class);
  }
  
  public function listDatafeeds($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], DatafeedsListResponse::class);
  }
  
  public function update($merchantId, $datafeedId, Datafeed $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'datafeedId' => $datafeedId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Datafeed::class);
  }
}


class_alias(Datafeeds::class, 'Google_Service_ShoppingContent_Resource_Datafeeds');
