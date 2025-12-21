<?php


namespace Google\Service\Css;

class QuotaGroup extends \Google\Collection
{
  protected $collection_key = 'methodDetails';
  protected $methodDetailsType = MethodDetails::class;
  protected $methodDetailsDataType = 'array';
  
  public $name;
  
  public $quotaLimit;
  
  public $quotaMinuteLimit;
  
  public $quotaUsage;

  
  public function setMethodDetails($methodDetails)
  {
    $this->methodDetails = $methodDetails;
  }
  
  public function getMethodDetails()
  {
    return $this->methodDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(QuotaGroup::class, 'Google_Service_Css_QuotaGroup');
