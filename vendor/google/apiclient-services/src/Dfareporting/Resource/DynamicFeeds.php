<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\DynamicFeed;
use Google\Service\Dfareporting\DynamicFeedsInsertRequest;


class DynamicFeeds extends \Google\Service\Resource
{
  
  public function get($dynamicFeedId, $optParams = [])
  {
    $params = ['dynamicFeedId' => $dynamicFeedId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DynamicFeed::class);
  }
  
  public function insert(DynamicFeedsInsertRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], DynamicFeed::class);
  }
  
  public function retransform($dynamicFeedId, $optParams = [])
  {
    $params = ['dynamicFeedId' => $dynamicFeedId];
    $params = array_merge($params, $optParams);
    return $this->call('retransform', [$params], DynamicFeed::class);
  }
  
  public function update(DynamicFeed $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], DynamicFeed::class);
  }
}


class_alias(DynamicFeeds::class, 'Google_Service_Dfareporting_Resource_DynamicFeeds');
