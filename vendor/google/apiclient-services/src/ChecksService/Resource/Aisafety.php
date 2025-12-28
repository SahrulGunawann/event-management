<?php


namespace Google\Service\ChecksService\Resource;

use Google\Service\ChecksService\GoogleChecksAisafetyV1alphaClassifyContentRequest;
use Google\Service\ChecksService\GoogleChecksAisafetyV1alphaClassifyContentResponse;


class Aisafety extends \Google\Service\Resource
{
  
  public function classifyContent(GoogleChecksAisafetyV1alphaClassifyContentRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('classifyContent', [$params], GoogleChecksAisafetyV1alphaClassifyContentResponse::class);
  }
}


class_alias(Aisafety::class, 'Google_Service_ChecksService_Resource_Aisafety');
