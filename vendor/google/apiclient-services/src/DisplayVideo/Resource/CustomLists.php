<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\CustomList;
use Google\Service\DisplayVideo\ListCustomListsResponse;


class CustomLists extends \Google\Service\Resource
{
  
  public function get($customListId, $optParams = [])
  {
    $params = ['customListId' => $customListId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CustomList::class);
  }
  
  public function listCustomLists($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCustomListsResponse::class);
  }
}


class_alias(CustomLists::class, 'Google_Service_DisplayVideo_Resource_CustomLists');
