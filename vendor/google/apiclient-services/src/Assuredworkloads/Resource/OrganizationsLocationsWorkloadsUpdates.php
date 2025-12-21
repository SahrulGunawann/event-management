<?php


namespace Google\Service\Assuredworkloads\Resource;

use Google\Service\Assuredworkloads\GoogleCloudAssuredworkloadsV1ApplyWorkloadUpdateRequest;
use Google\Service\Assuredworkloads\GoogleCloudAssuredworkloadsV1ListWorkloadUpdatesResponse;
use Google\Service\Assuredworkloads\GoogleLongrunningOperation;


class OrganizationsLocationsWorkloadsUpdates extends \Google\Service\Resource
{
  
  public function apply($name, GoogleCloudAssuredworkloadsV1ApplyWorkloadUpdateRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('apply', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listOrganizationsLocationsWorkloadsUpdates($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAssuredworkloadsV1ListWorkloadUpdatesResponse::class);
  }
}


class_alias(OrganizationsLocationsWorkloadsUpdates::class, 'Google_Service_Assuredworkloads_Resource_OrganizationsLocationsWorkloadsUpdates');
