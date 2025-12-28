<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\SafetyLabelsUpdateRequest;
use Google\Service\AndroidPublisher\SafetyLabelsUpdateResponse;


class Applications extends \Google\Service\Resource
{
  
  public function dataSafety($packageName, SafetyLabelsUpdateRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('dataSafety', [$params], SafetyLabelsUpdateResponse::class);
  }
}


class_alias(Applications::class, 'Google_Service_AndroidPublisher_Resource_Applications');
