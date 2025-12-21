<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListLogsResponse;
use Google\Service\Logging\LoggingEmpty;


class BillingAccountsLogs extends \Google\Service\Resource
{
  
  public function delete($logName, $optParams = [])
  {
    $params = ['logName' => $logName];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], LoggingEmpty::class);
  }
  
  public function listBillingAccountsLogs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLogsResponse::class);
  }
}


class_alias(BillingAccountsLogs::class, 'Google_Service_Logging_Resource_BillingAccountsLogs');
