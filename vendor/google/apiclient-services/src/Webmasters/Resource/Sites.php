<?php


namespace Google\Service\Webmasters\Resource;

use Google\Service\Webmasters\SitesListResponse;
use Google\Service\Webmasters\WmxSite;


class Sites extends \Google\Service\Resource
{
  
  public function add($siteUrl, $optParams = [])
  {
    $params = ['siteUrl' => $siteUrl];
    $params = array_merge($params, $optParams);
    return $this->call('add', [$params]);
  }
  
  public function delete($siteUrl, $optParams = [])
  {
    $params = ['siteUrl' => $siteUrl];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($siteUrl, $optParams = [])
  {
    $params = ['siteUrl' => $siteUrl];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], WmxSite::class);
  }
  
  public function listSites($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SitesListResponse::class);
  }
}


class_alias(Sites::class, 'Google_Service_Webmasters_Resource_Sites');
