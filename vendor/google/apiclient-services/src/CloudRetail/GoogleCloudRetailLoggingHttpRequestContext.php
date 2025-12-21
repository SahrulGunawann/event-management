<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailLoggingHttpRequestContext extends \Google\Model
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


class_alias(GoogleCloudRetailLoggingHttpRequestContext::class, 'Google_Service_CloudRetail_GoogleCloudRetailLoggingHttpRequestContext');
