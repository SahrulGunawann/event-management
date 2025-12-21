<?php


namespace Google\Service\ServiceControl\Resource;

use Google\Service\ServiceControl\CheckRequest;
use Google\Service\ServiceControl\CheckResponse;
use Google\Service\ServiceControl\ReportRequest;
use Google\Service\ServiceControl\ReportResponse;


class Services extends \Google\Service\Resource
{
  
  public function check($serviceName, CheckRequest $postBody, $optParams = [])
  {
    $params = ['serviceName' => $serviceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('check', [$params], CheckResponse::class);
  }
  
  public function report($serviceName, ReportRequest $postBody, $optParams = [])
  {
    $params = ['serviceName' => $serviceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('report', [$params], ReportResponse::class);
  }
}


class_alias(Services::class, 'Google_Service_ServiceControl_Resource_Services');
