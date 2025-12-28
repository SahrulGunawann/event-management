<?php


namespace Google\Service\SA360\Resource;

use Google\Service\SA360\GoogleAdsSearchads360V0ResourcesSearchAds360Field;
use Google\Service\SA360\GoogleAdsSearchads360V0ServicesSearchSearchAds360FieldsRequest;
use Google\Service\SA360\GoogleAdsSearchads360V0ServicesSearchSearchAds360FieldsResponse;


class SearchAds360Fields extends \Google\Service\Resource
{
  
  public function get($resourceName, $optParams = [])
  {
    $params = ['resourceName' => $resourceName];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleAdsSearchads360V0ResourcesSearchAds360Field::class);
  }
  
  public function search(GoogleAdsSearchads360V0ServicesSearchSearchAds360FieldsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleAdsSearchads360V0ServicesSearchSearchAds360FieldsResponse::class);
  }
}


class_alias(SearchAds360Fields::class, 'Google_Service_SA360_Resource_SearchAds360Fields');
