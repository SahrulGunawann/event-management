<?php


namespace Google\Service\ShoppingContent;

class ReturnPolicySeasonalOverride extends \Google\Model
{
  
  public $endDate;
  
  public $name;
  protected $policyType = ReturnPolicyPolicy::class;
  protected $policyDataType = '';
  
  public $startDate;

  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicy(ReturnPolicyPolicy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
}


class_alias(ReturnPolicySeasonalOverride::class, 'Google_Service_ShoppingContent_ReturnPolicySeasonalOverride');
