<?php


namespace Google\Service\GoogleAnalyticsAdmin\Resource;

use Google\Service\GoogleAnalyticsAdmin\GoogleAnalyticsAdminV1alphaListSearchAds360LinksResponse;
use Google\Service\GoogleAnalyticsAdmin\GoogleAnalyticsAdminV1alphaSearchAds360Link;
use Google\Service\GoogleAnalyticsAdmin\GoogleProtobufEmpty;


class PropertiesSearchAds360Links extends \Google\Service\Resource
{
  
  public function create($parent, GoogleAnalyticsAdminV1alphaSearchAds360Link $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleAnalyticsAdminV1alphaSearchAds360Link::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleAnalyticsAdminV1alphaSearchAds360Link::class);
  }
  
  public function listPropertiesSearchAds360Links($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleAnalyticsAdminV1alphaListSearchAds360LinksResponse::class);
  }
  
  public function patch($name, GoogleAnalyticsAdminV1alphaSearchAds360Link $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleAnalyticsAdminV1alphaSearchAds360Link::class);
  }
}


class_alias(PropertiesSearchAds360Links::class, 'Google_Service_GoogleAnalyticsAdmin_Resource_PropertiesSearchAds360Links');
