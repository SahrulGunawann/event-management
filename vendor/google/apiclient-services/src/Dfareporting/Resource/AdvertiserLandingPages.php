<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\AdvertiserLandingPagesListResponse;
use Google\Service\Dfareporting\LandingPage;


class AdvertiserLandingPages extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], LandingPage::class);
  }
  
  public function insert($profileId, LandingPage $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LandingPage::class);
  }
  
  public function listAdvertiserLandingPages($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AdvertiserLandingPagesListResponse::class);
  }
  
  public function patch($profileId, $id, LandingPage $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], LandingPage::class);
  }
  
  public function update($profileId, LandingPage $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], LandingPage::class);
  }
}


class_alias(AdvertiserLandingPages::class, 'Google_Service_Dfareporting_Resource_AdvertiserLandingPages');
