<?php


namespace Google\Service\DoubleClickBidManager\Resource;

use Google\Service\DoubleClickBidManager\ListReportsResponse;


class Reports extends \Google\Service\Resource
{
  
  public function listreports($queryId, $optParams = [])
  {
    $params = ['queryId' => $queryId];
    $params = array_merge($params, $optParams);
    return $this->call('listreports', [$params], ListReportsResponse::class);
  }
}


class_alias(Reports::class, 'Google_Service_DoubleClickBidManager_Resource_Reports');
