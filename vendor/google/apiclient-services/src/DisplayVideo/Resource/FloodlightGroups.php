<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\FloodlightGroup;


class FloodlightGroups extends \Google\Service\Resource
{
  
  public function get($floodlightGroupId, $optParams = [])
  {
    $params = ['floodlightGroupId' => $floodlightGroupId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FloodlightGroup::class);
  }
  
  public function patch($floodlightGroupId, FloodlightGroup $postBody, $optParams = [])
  {
    $params = ['floodlightGroupId' => $floodlightGroupId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], FloodlightGroup::class);
  }
}


class_alias(FloodlightGroups::class, 'Google_Service_DisplayVideo_Resource_FloodlightGroups');
