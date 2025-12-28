<?php


namespace Google\Service\ChromeUXReport;

class UrlNormalization extends \Google\Model
{
  
  public $normalizedUrl;
  
  public $originalUrl;

  
  public function setNormalizedUrl($normalizedUrl)
  {
    $this->normalizedUrl = $normalizedUrl;
  }
  
  public function getNormalizedUrl()
  {
    return $this->normalizedUrl;
  }
  
  public function setOriginalUrl($originalUrl)
  {
    $this->originalUrl = $originalUrl;
  }
  
  public function getOriginalUrl()
  {
    return $this->originalUrl;
  }
}


class_alias(UrlNormalization::class, 'Google_Service_ChromeUXReport_UrlNormalization');
