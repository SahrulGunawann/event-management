<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineLoggingErrorContext extends \Google\Model
{
  protected $httpRequestType = GoogleCloudDiscoveryengineLoggingHttpRequestContext::class;
  protected $httpRequestDataType = '';
  protected $reportLocationType = GoogleCloudDiscoveryengineLoggingSourceLocation::class;
  protected $reportLocationDataType = '';

  
  public function setHttpRequest(GoogleCloudDiscoveryengineLoggingHttpRequestContext $httpRequest)
  {
    $this->httpRequest = $httpRequest;
  }
  
  public function getHttpRequest()
  {
    return $this->httpRequest;
  }
  
  public function setReportLocation(GoogleCloudDiscoveryengineLoggingSourceLocation $reportLocation)
  {
    $this->reportLocation = $reportLocation;
  }
  
  public function getReportLocation()
  {
    return $this->reportLocation;
  }
}


class_alias(GoogleCloudDiscoveryengineLoggingErrorContext::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineLoggingErrorContext');
