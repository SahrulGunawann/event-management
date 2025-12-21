<?php


namespace Google\Service\YouTubeReporting\Resource;

use Google\Service\YouTubeReporting\ListReportTypesResponse;


class ReportTypes extends \Google\Service\Resource
{
  
  public function listReportTypes($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReportTypesResponse::class);
  }
}


class_alias(ReportTypes::class, 'Google_Service_YouTubeReporting_Resource_ReportTypes');
