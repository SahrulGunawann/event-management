<?php


namespace Google\Service\CloudAsset\Resource;

use Google\Service\CloudAsset\CloudassetEmpty;
use Google\Service\CloudAsset\CreateFeedRequest;
use Google\Service\CloudAsset\Feed;
use Google\Service\CloudAsset\ListFeedsResponse;
use Google\Service\CloudAsset\UpdateFeedRequest;


class Feeds extends \Google\Service\Resource
{
  
  public function create($parent, CreateFeedRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Feed::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], CloudassetEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Feed::class);
  }
  
  public function listFeeds($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFeedsResponse::class);
  }
  
  public function patch($name, UpdateFeedRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Feed::class);
  }
}


class_alias(Feeds::class, 'Google_Service_CloudAsset_Resource_Feeds');
