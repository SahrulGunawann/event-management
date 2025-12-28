<?php


namespace Google\Service\Acceleratedmobilepageurl\Resource;

use Google\Service\Acceleratedmobilepageurl\BatchGetAmpUrlsRequest;
use Google\Service\Acceleratedmobilepageurl\BatchGetAmpUrlsResponse;


class AmpUrls extends \Google\Service\Resource
{
  
  public function batchGet(BatchGetAmpUrlsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchGet', [$params], BatchGetAmpUrlsResponse::class);
  }
}


class_alias(AmpUrls::class, 'Google_Service_Acceleratedmobilepageurl_Resource_AmpUrls');
