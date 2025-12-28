<?php


namespace Google\Service\Compute;

class ConsistentHashLoadBalancerSettings extends \Google\Model
{
  protected $httpCookieType = ConsistentHashLoadBalancerSettingsHttpCookie::class;
  protected $httpCookieDataType = '';
  
  public $httpHeaderName;
  
  public $minimumRingSize;

  
  public function setHttpCookie(ConsistentHashLoadBalancerSettingsHttpCookie $httpCookie)
  {
    $this->httpCookie = $httpCookie;
  }
  
  public function getHttpCookie()
  {
    return $this->httpCookie;
  }
  
  public function setHttpHeaderName($httpHeaderName)
  {
    $this->httpHeaderName = $httpHeaderName;
  }
  
  public function getHttpHeaderName()
  {
    return $this->httpHeaderName;
  }
  
  public function setMinimumRingSize($minimumRingSize)
  {
    $this->minimumRingSize = $minimumRingSize;
  }
  
  public function getMinimumRingSize()
  {
    return $this->minimumRingSize;
  }
}


class_alias(ConsistentHashLoadBalancerSettings::class, 'Google_Service_Compute_ConsistentHashLoadBalancerSettings');
