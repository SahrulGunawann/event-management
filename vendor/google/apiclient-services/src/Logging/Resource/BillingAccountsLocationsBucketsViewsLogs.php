<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListLogsResponse;


class BillingAccountsLocationsBucketsViewsLogs extends \Google\Service\Resource
{
  
  public function listBillingAccountsLocationsBucketsViewsLogs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLogsResponse::class);
  }
}


class_alias(BillingAccountsLocationsBucketsViewsLogs::class, 'Google_Service_Logging_Resource_BillingAccountsLocationsBucketsViewsLogs');
