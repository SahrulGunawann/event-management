<?php


namespace Google\Service\AdSensePlatform\Resource;

use Google\Service\AdSensePlatform\AdsenseplatformEmpty;
use Google\Service\AdSensePlatform\ListSitesResponse;
use Google\Service\AdSensePlatform\RequestSiteReviewResponse;
use Google\Service\AdSensePlatform\Site;


class PlatformsAccountsSites extends \Google\Service\Resource
{
  
  public function create($parent, Site $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Site::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], AdsenseplatformEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Site::class);
  }
  
  public function listPlatformsAccountsSites($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSitesResponse::class);
  }
  
  public function requestReview($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('requestReview', [$params], RequestSiteReviewResponse::class);
  }
}


class_alias(PlatformsAccountsSites::class, 'Google_Service_AdSensePlatform_Resource_PlatformsAccountsSites');
