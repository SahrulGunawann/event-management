<?php


namespace Google\Service\ShoppingContent;

class MethodQuota extends \Google\Model
{
  
  public $method;
  
  public $quotaLimit;
  
  public $quotaMinuteLimit;
  
  public $quotaUsage;

  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setQuotaLimit($quotaLimit)
  {
    $this->quotaLimit = $quotaLimit;
  }
  
  public function getQuotaLimit()
  {
    return $this->quotaLimit;
  }
  
  public function setQuotaMinuteLimit($quotaMinuteLimit)
  {
    $this->quotaMinuteLimit = $quotaMinuteLimit;
  }
  
  public function getQuotaMinuteLimit()
  {
    return $this->quotaMinuteLimit;
  }
  
  public function setQuotaUsage($quotaUsage)
  {
    $this->quotaUsage = $quotaUsage;
  }
  
  public function getQuotaUsage()
  {
    return $this->quotaUsage;
  }
}


class_alias(MethodQuota::class, 'Google_Service_ShoppingContent_MethodQuota');
