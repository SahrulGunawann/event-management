<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI\Resource;

use Google\Service\GoogleMarketingPlatformAdminAPI\FindSalesPartnerManagedClientsRequest;
use Google\Service\GoogleMarketingPlatformAdminAPI\FindSalesPartnerManagedClientsResponse;
use Google\Service\GoogleMarketingPlatformAdminAPI\ListOrganizationsResponse;
use Google\Service\GoogleMarketingPlatformAdminAPI\Organization;
use Google\Service\GoogleMarketingPlatformAdminAPI\ReportPropertyUsageRequest;
use Google\Service\GoogleMarketingPlatformAdminAPI\ReportPropertyUsageResponse;


class Organizations extends \Google\Service\Resource
{
  
  public function findSalesPartnerManagedClients($organization, FindSalesPartnerManagedClientsRequest $postBody, $optParams = [])
  {
    $params = ['organization' => $organization, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('findSalesPartnerManagedClients', [$params], FindSalesPartnerManagedClientsResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Organization::class);
  }
  
  public function listOrganizations($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOrganizationsResponse::class);
  }
  
  public function reportPropertyUsage($organization, ReportPropertyUsageRequest $postBody, $optParams = [])
  {
    $params = ['organization' => $organization, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reportPropertyUsage', [$params], ReportPropertyUsageResponse::class);
  }
}


class_alias(Organizations::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_Resource_Organizations');
