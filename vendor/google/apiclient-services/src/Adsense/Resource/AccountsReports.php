<?php


namespace Google\Service\Adsense\Resource;

use Google\Service\Adsense\HttpBody;
use Google\Service\Adsense\ReportResult;
use Google\Service\Adsense\SavedReport;


class AccountsReports extends \Google\Service\Resource
{
  
  public function generate($account, $optParams = [])
  {
    $params = ['account' => $account];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], ReportResult::class);
  }
  
  public function generateCsv($account, $optParams = [])
  {
    $params = ['account' => $account];
    $params = array_merge($params, $optParams);
    return $this->call('generateCsv', [$params], HttpBody::class);
  }
  
  public function getSaved($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getSaved', [$params], SavedReport::class);
  }
}


class_alias(AccountsReports::class, 'Google_Service_Adsense_Resource_AccountsReports');
