<?php


namespace Google\Service\DataTransfer\Resource;

use Google\Service\DataTransfer\Application;
use Google\Service\DataTransfer\ApplicationsListResponse;


class Applications extends \Google\Service\Resource
{
  
  public function get($applicationId, $optParams = [])
  {
    $params = ['applicationId' => $applicationId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Application::class);
  }
  
  public function listApplications($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ApplicationsListResponse::class);
  }
}


class_alias(Applications::class, 'Google_Service_DataTransfer_Resource_Applications');
