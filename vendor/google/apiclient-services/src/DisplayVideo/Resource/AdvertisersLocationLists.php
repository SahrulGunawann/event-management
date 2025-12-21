<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\ListLocationListsResponse;
use Google\Service\DisplayVideo\LocationList;


class AdvertisersLocationLists extends \Google\Service\Resource
{
  
  public function create($advertiserId, LocationList $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], LocationList::class);
  }
  
  public function get($advertiserId, $locationListId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'locationListId' => $locationListId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], LocationList::class);
  }
  
  public function listAdvertisersLocationLists($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationListsResponse::class);
  }
  
  public function patch($advertiserId, $locationListId, LocationList $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'locationListId' => $locationListId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], LocationList::class);
  }
}


class_alias(AdvertisersLocationLists::class, 'Google_Service_DisplayVideo_Resource_AdvertisersLocationLists');
