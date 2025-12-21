<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListRecentQueriesResponse;


class BillingAccountsLocationsRecentQueries extends \Google\Service\Resource
{
  
  public function listBillingAccountsLocationsRecentQueries($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRecentQueriesResponse::class);
  }
}


class_alias(BillingAccountsLocationsRecentQueries::class, 'Google_Service_Logging_Resource_BillingAccountsLocationsRecentQueries');
