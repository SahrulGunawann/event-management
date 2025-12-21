<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailLoggingErrorContext extends \Google\Model
{
  protected $httpRequestType = GoogleCloudRetailLoggingHttpRequestContext::class;
  protected $httpRequestDataType = '';
  protected $reportLocationType = GoogleCloudRetailLoggingSourceLocation::class;
  protected $reportLocationDataType = '';

  
  public function setHttpRequest(GoogleCloudRetailLoggingHttpRequestContext $httpRequest)
  {
    $this->httpRequest = $httpRequest;
  }
  
  public function getHttpRequest()
  {
    return $this->httpRequest;
  }
  
  public function setReportLocation(GoogleCloudRetailLoggingSourceLocation $reportLocation)
  {
    $this->reportLocation = $reportLocation;
  }
  
  public function getReportLocation()
  {
    return $this->reportLocation;
  }
}


class_alias(GoogleCloudRetailLoggingErrorContext::class, 'Google_Service_CloudRetail_GoogleCloudRetailLoggingErrorContext');
