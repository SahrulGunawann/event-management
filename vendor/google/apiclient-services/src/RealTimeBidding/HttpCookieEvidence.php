<?php


namespace Google\Service\RealTimeBidding;

class HttpCookieEvidence extends \Google\Collection
{
  protected $collection_key = 'cookieNames';
  
  public $cookieNames;
  
  public $maxCookieCount;

  
  public function setCookieNames($cookieNames)
  {
    $this->cookieNames = $cookieNames;
  }
  
  public function getCookieNames()
  {
    return $this->cookieNames;
  }
  
  public function setMaxCookieCount($maxCookieCount)
  {
    $this->maxCookieCount = $maxCookieCount;
  }
  
  public function getMaxCookieCount()
  {
    return $this->maxCookieCount;
  }
}


class_alias(HttpCookieEvidence::class, 'Google_Service_RealTimeBidding_HttpCookieEvidence');
