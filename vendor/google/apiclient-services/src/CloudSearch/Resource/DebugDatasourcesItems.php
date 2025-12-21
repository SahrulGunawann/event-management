<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\CheckAccessResponse;
use Google\Service\CloudSearch\Principal;
use Google\Service\CloudSearch\SearchItemsByViewUrlRequest;
use Google\Service\CloudSearch\SearchItemsByViewUrlResponse;


class DebugDatasourcesItems extends \Google\Service\Resource
{
  
  public function checkAccess($name, Principal $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('checkAccess', [$params], CheckAccessResponse::class);
  }
  
  public function searchByViewUrl($name, SearchItemsByViewUrlRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('searchByViewUrl', [$params], SearchItemsByViewUrlResponse::class);
  }
}


class_alias(DebugDatasourcesItems::class, 'Google_Service_CloudSearch_Resource_DebugDatasourcesItems');
