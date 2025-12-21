<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI\Resource;

use Google\Service\GoogleMarketingPlatformAdminAPI\AnalyticsAccountLink;
use Google\Service\GoogleMarketingPlatformAdminAPI\ListAnalyticsAccountLinksResponse;
use Google\Service\GoogleMarketingPlatformAdminAPI\MarketingplatformadminEmpty;
use Google\Service\GoogleMarketingPlatformAdminAPI\SetPropertyServiceLevelRequest;
use Google\Service\GoogleMarketingPlatformAdminAPI\SetPropertyServiceLevelResponse;


class OrganizationsAnalyticsAccountLinks extends \Google\Service\Resource
{
  
  public function create($parent, AnalyticsAccountLink $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AnalyticsAccountLink::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], MarketingplatformadminEmpty::class);
  }
  
  public function listOrganizationsAnalyticsAccountLinks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAnalyticsAccountLinksResponse::class);
  }
  
  public function setPropertyServiceLevel($analyticsAccountLink, SetPropertyServiceLevelRequest $postBody, $optParams = [])
  {
    $params = ['analyticsAccountLink' => $analyticsAccountLink, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setPropertyServiceLevel', [$params], SetPropertyServiceLevelResponse::class);
  }
}


class_alias(OrganizationsAnalyticsAccountLinks::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_Resource_OrganizationsAnalyticsAccountLinks');
