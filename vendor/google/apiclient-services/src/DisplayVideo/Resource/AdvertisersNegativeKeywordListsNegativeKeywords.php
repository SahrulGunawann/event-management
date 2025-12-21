<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\BulkEditNegativeKeywordsRequest;
use Google\Service\DisplayVideo\BulkEditNegativeKeywordsResponse;
use Google\Service\DisplayVideo\DisplayvideoEmpty;
use Google\Service\DisplayVideo\ListNegativeKeywordsResponse;
use Google\Service\DisplayVideo\NegativeKeyword;
use Google\Service\DisplayVideo\ReplaceNegativeKeywordsRequest;
use Google\Service\DisplayVideo\ReplaceNegativeKeywordsResponse;


class AdvertisersNegativeKeywordListsNegativeKeywords extends \Google\Service\Resource
{
  
  public function bulkEdit($advertiserId, $negativeKeywordListId, BulkEditNegativeKeywordsRequest $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'negativeKeywordListId' => $negativeKeywordListId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('bulkEdit', [$params], BulkEditNegativeKeywordsResponse::class);
  }
  
  public function create($advertiserId, $negativeKeywordListId, NegativeKeyword $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'negativeKeywordListId' => $negativeKeywordListId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], NegativeKeyword::class);
  }
  
  public function delete($advertiserId, $negativeKeywordListId, $keywordValue, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'negativeKeywordListId' => $negativeKeywordListId, 'keywordValue' => $keywordValue];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], DisplayvideoEmpty::class);
  }
  
  public function listAdvertisersNegativeKeywordListsNegativeKeywords($advertiserId, $negativeKeywordListId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'negativeKeywordListId' => $negativeKeywordListId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNegativeKeywordsResponse::class);
  }
  
  public function replace($advertiserId, $negativeKeywordListId, ReplaceNegativeKeywordsRequest $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'negativeKeywordListId' => $negativeKeywordListId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('replace', [$params], ReplaceNegativeKeywordsResponse::class);
  }
}


class_alias(AdvertisersNegativeKeywordListsNegativeKeywords::class, 'Google_Service_DisplayVideo_Resource_AdvertisersNegativeKeywordListsNegativeKeywords');
