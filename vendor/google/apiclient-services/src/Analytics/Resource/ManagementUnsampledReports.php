<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\UnsampledReport;
use Google\Service\Analytics\UnsampledReports;


class ManagementUnsampledReports extends \Google\Service\Resource
{
  
  public function delete($accountId, $webPropertyId, $profileId, $unsampledReportId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'profileId' => $profileId, 'unsampledReportId' => $unsampledReportId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($accountId, $webPropertyId, $profileId, $unsampledReportId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'profileId' => $profileId, 'unsampledReportId' => $unsampledReportId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UnsampledReport::class);
  }
  
  public function insert($accountId, $webPropertyId, $profileId, UnsampledReport $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], UnsampledReport::class);
  }
  
  public function listManagementUnsampledReports($accountId, $webPropertyId, $profileId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], UnsampledReports::class);
  }
}


class_alias(ManagementUnsampledReports::class, 'Google_Service_Analytics_Resource_ManagementUnsampledReports');
