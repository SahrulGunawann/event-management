<?php


namespace Google\Service\YouTubeReporting\Resource;

use Google\Service\YouTubeReporting\ListReportsResponse;
use Google\Service\YouTubeReporting\Report;


class JobsReports extends \Google\Service\Resource
{
  
  public function get($jobId, $reportId, $optParams = [])
  {
    $params = ['jobId' => $jobId, 'reportId' => $reportId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Report::class);
  }
  
  public function listJobsReports($jobId, $optParams = [])
  {
    $params = ['jobId' => $jobId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReportsResponse::class);
  }
}


class_alias(JobsReports::class, 'Google_Service_YouTubeReporting_Resource_JobsReports');
