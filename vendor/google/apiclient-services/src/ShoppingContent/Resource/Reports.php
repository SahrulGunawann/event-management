<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\SearchRequest;
use Google\Service\ShoppingContent\SearchResponse;


class Reports extends \Google\Service\Resource
{
  
  public function search($merchantId, SearchRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchResponse::class);
  }
}


class_alias(Reports::class, 'Google_Service_ShoppingContent_Resource_Reports');
