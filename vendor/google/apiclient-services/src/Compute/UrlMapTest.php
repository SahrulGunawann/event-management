<?php


namespace Google\Service\Compute;

class UrlMapTest extends \Google\Collection
{
  protected $collection_key = 'headers';
  
  public $description;
  
  public $expectedOutputUrl;
  
  public $expectedRedirectResponseCode;
  protected $headersType = UrlMapTestHeader::class;
  protected $headersDataType = 'array';
  
  public $host;
  
  public $path;
  
  public $service;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(UrlMapTest::class, 'Google_Service_Compute_UrlMapTest');
