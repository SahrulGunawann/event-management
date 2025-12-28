<?php


namespace Google\Service\Digitalassetlinks\Resource;

use Google\Service\Digitalassetlinks\BulkCheckRequest;
use Google\Service\Digitalassetlinks\BulkCheckResponse;
use Google\Service\Digitalassetlinks\CheckResponse;


class Assetlinks extends \Google\Service\Resource
{
  
  public function bulkCheck(BulkCheckRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('bulkCheck', [$params], BulkCheckResponse::class);
  }
  
  public function check($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('check', [$params], CheckResponse::class);
  }
}


class_alias(Assetlinks::class, 'Google_Service_Digitalassetlinks_Resource_Assetlinks');
