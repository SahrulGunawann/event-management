<?php


namespace Google\Service\CloudVideoIntelligence\Resource;

use Google\Service\CloudVideoIntelligence\GoogleCloudVideointelligenceV1AnnotateVideoRequest;
use Google\Service\CloudVideoIntelligence\GoogleLongrunningOperation;


class Videos extends \Google\Service\Resource
{
  
  public function annotate(GoogleCloudVideointelligenceV1AnnotateVideoRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('annotate', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(Videos::class, 'Google_Service_CloudVideoIntelligence_Resource_Videos');
