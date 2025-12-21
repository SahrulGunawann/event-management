<?php


namespace Google\Service\RealTimeBidding;

class DomainCalls extends \Google\Model
{
  
  public $domain;
  
  public $httpCallCount;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setHttpCallCount($httpCallCount)
  {
    $this->httpCallCount = $httpCallCount;
  }
  
  public function getHttpCallCount()
  {
    return $this->httpCallCount;
  }
}


class_alias(DomainCalls::class, 'Google_Service_RealTimeBidding_DomainCalls');
