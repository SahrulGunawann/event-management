<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineLoggingHttpRequestContext extends \Google\Model
{
  
  public $responseStatusCode;

  
  public function setResponseStatusCode($responseStatusCode)
  {
    $this->responseStatusCode = $responseStatusCode;
  }
  
  public function getResponseStatusCode()
  {
    return $this->responseStatusCode;
  }
}


class_alias(GoogleCloudDiscoveryengineLoggingHttpRequestContext::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineLoggingHttpRequestContext');
