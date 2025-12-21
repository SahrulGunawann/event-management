<?php


namespace Google\Service\Testing\Resource;

use Google\Service\Testing\FileReference;
use Google\Service\Testing\GetApkDetailsResponse;


class ApplicationDetailService extends \Google\Service\Resource
{
  
  public function getApkDetails(FileReference $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('getApkDetails', [$params], GetApkDetailsResponse::class);
  }
}


class_alias(ApplicationDetailService::class, 'Google_Service_Testing_Resource_ApplicationDetailService');
