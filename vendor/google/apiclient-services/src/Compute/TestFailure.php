<?php


namespace Google\Service\Compute;

class TestFailure extends \Google\Collection
{
  protected $collection_key = 'headers';
  
  public $actualOutputUrl;
  
  public $actualRedirectResponseCode;
  
  public $actualService;
  
  public $expectedOutputUrl;
  
  public $expectedRedirectResponseCode;
  
  public $expectedService;
  protected $headersType = UrlMapTestHeader::class;
  protected $headersDataType = 'array';
  
  public $host;
  
  public $path;

  
  public function setActualOutputUrl($actualOutputUrl)
  {
    $this->actualOutputUrl = $actualOutputUrl;
  }
  
  public function getActualOutputUrl()
  {
    return $this->actualOutputUrl;
  }
  
  public function setActualRedirectResponseCode($actualRedirectResponseCode)
  {
    $this->actualRedirectResponseCode = $actualRedirectResponseCode;
  }
  
  public function getActualRedirectResponseCode()
  {
    return $this->actualRedirectResponseCode;
  }
  
  public function setActualService($actualService)
  {
    $this->actualService = $actualService;
  }
  
  public function getActualService()
  {
    return $this->actualService;
  }
  
  public function setExpectedOutputUrl($expectedOutputUrl)
  {
    $this->expectedOutputUrl = $expectedOutputUrl;
  }
  
  public function getExpectedOutputUrl()
  {
    return $this->expectedOutputUrl;
  }
  
  public function setExpectedRedirectResponseCode($expectedRedirectResponseCode)
  {
    $this->expectedRedirectResponseCode = $expectedRedirectResponseCode;
  }
  
  public function getExpectedRedirectResponseCode()
  {
    return $this->expectedRedirectResponseCode;
  }
  
  public function setExpectedService($expectedService)
  {
    $this->expectedService = $expectedService;
  }
  
  public function getExpectedService()
  {
    return $this->expectedService;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(TestFailure::class, 'Google_Service_Compute_TestFailure');
