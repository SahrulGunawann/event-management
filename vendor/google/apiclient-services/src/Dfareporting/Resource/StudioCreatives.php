<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\StudioCreative;


class StudioCreatives extends \Google\Service\Resource
{
  
  public function get($studioCreativeId, $optParams = [])
  {
    $params = ['studioCreativeId' => $studioCreativeId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], StudioCreative::class);
  }
  
  public function insert(StudioCreative $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], StudioCreative::class);
  }
  
  public function publish($studioCreativeId, $optParams = [])
  {
    $params = ['studioCreativeId' => $studioCreativeId];
    $params = array_merge($params, $optParams);
    return $this->call('publish', [$params]);
  }
}


class_alias(StudioCreatives::class, 'Google_Service_Dfareporting_Resource_StudioCreatives');
