<?php


namespace Google\Service\Cloudchannel\Resource;

use Google\Service\Cloudchannel\GoogleCloudChannelV1FetchReportResultsRequest;
use Google\Service\Cloudchannel\GoogleCloudChannelV1FetchReportResultsResponse;


class AccountsReportJobs extends \Google\Service\Resource
{
  
  public function fetchReportResults($reportJob, GoogleCloudChannelV1FetchReportResultsRequest $postBody, $optParams = [])
  {
    $params = ['reportJob' => $reportJob, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('fetchReportResults', [$params], GoogleCloudChannelV1FetchReportResultsResponse::class);
  }
}


class_alias(AccountsReportJobs::class, 'Google_Service_Cloudchannel_Resource_AccountsReportJobs');
