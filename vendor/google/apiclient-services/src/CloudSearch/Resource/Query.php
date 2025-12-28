<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\DebugResponse;
use Google\Service\CloudSearch\RemoveActivityRequest;
use Google\Service\CloudSearch\RemoveActivityResponse;
use Google\Service\CloudSearch\SearchRequest;
use Google\Service\CloudSearch\SearchResponse;
use Google\Service\CloudSearch\SuggestRequest;
use Google\Service\CloudSearch\SuggestResponse;


class Query extends \Google\Service\Resource
{
  
  public function debugSearch(SearchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('debugSearch', [$params], DebugResponse::class);
  }
  
  public function removeActivity(RemoveActivityRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeActivity', [$params], RemoveActivityResponse::class);
  }
  
  public function search(SearchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchResponse::class);
  }
  
  public function suggest(SuggestRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('suggest', [$params], SuggestResponse::class);
  }
}


class_alias(Query::class, 'Google_Service_CloudSearch_Resource_Query');
