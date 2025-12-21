<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListLogsResponse;


class OrganizationsLocationsBucketsViewsLogs extends \Google\Service\Resource
{
  
  public function listOrganizationsLocationsBucketsViewsLogs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLogsResponse::class);
  }
}


class_alias(OrganizationsLocationsBucketsViewsLogs::class, 'Google_Service_Logging_Resource_OrganizationsLocationsBucketsViewsLogs');
