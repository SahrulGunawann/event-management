<?php


namespace Google\Service\YouTubeAnalytics\Resource;

use Google\Service\YouTubeAnalytics\EmptyResponse;
use Google\Service\YouTubeAnalytics\GroupItem;
use Google\Service\YouTubeAnalytics\ListGroupItemsResponse;


class GroupItems extends \Google\Service\Resource
{
  
  public function delete($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], EmptyResponse::class);
  }
  
  public function insert(GroupItem $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], GroupItem::class);
  }
  
  public function listGroupItems($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGroupItemsResponse::class);
  }
}


class_alias(GroupItems::class, 'Google_Service_YouTubeAnalytics_Resource_GroupItems');
