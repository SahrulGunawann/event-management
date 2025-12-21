<?php


namespace Google\Service\Clouderrorreporting;

class ErrorContext extends \Google\Collection
{
  protected $collection_key = 'sourceReferences';
  protected $httpRequestType = HttpRequestContext::class;
  protected $httpRequestDataType = '';
  protected $reportLocationType = SourceLocation::class;
  protected $reportLocationDataType = '';
  protected $sourceReferencesType = SourceReference::class;
  protected $sourceReferencesDataType = 'array';
  
  public $user;

  
  public function setHttpRequest(HttpRequestContext $httpRequest)
  {
    $this->httpRequest = $httpRequest;
  }
  
  public function getHttpRequest()
  {
    return $this->httpRequest;
  }
  
  public function setReportLocation(SourceLocation $reportLocation)
  {
    $this->reportLocation = $reportLocation;
  }
  
  public function getReportLocation()
  {
    return $this->reportLocation;
  }
  
  public function setSourceReferences($sourceReferences)
  {
    $this->sourceReferences = $sourceReferences;
  }
  
  public function getSourceReferences()
  {
    return $this->sourceReferences;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(ErrorContext::class, 'Google_Service_Clouderrorreporting_ErrorContext');
