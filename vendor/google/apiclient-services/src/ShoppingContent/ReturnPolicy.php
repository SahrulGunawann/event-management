<?php


namespace Google\Service\ShoppingContent;

class ReturnPolicy extends \Google\Collection
{
  protected $collection_key = 'seasonalOverrides';
  
  public $country;
  
  public $kind;
  
  public $label;
  
  public $name;
  
  public $nonFreeReturnReasons;
  protected $policyType = ReturnPolicyPolicy::class;
  protected $policyDataType = '';
  
  public $returnPolicyId;
  protected $returnShippingFeeType = Price::class;
  protected $returnShippingFeeDataType = '';
  protected $seasonalOverridesType = ReturnPolicySeasonalOverride::class;
  protected $seasonalOverridesDataType = 'array';

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNonFreeReturnReasons($nonFreeReturnReasons)
  {
    $this->nonFreeReturnReasons = $nonFreeReturnReasons;
  }
  
  public function getNonFreeReturnReasons()
  {
    return $this->nonFreeReturnReasons;
  }
  
  public function setPolicy(ReturnPolicyPolicy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setReturnPolicyId($returnPolicyId)
  {
    $this->returnPolicyId = $returnPolicyId;
  }
  
  public function getReturnPolicyId()
  {
    return $this->returnPolicyId;
  }
  
  public function setReturnShippingFee(Price $returnShippingFee)
  {
    $this->returnShippingFee = $returnShippingFee;
  }
  
  public function getReturnShippingFee()
  {
    return $this->returnShippingFee;
  }
  
  public function setSeasonalOverrides($seasonalOverrides)
  {
    $this->seasonalOverrides = $seasonalOverrides;
  }
  
  public function getSeasonalOverrides()
  {
    return $this->seasonalOverrides;
  }
}


class_alias(ReturnPolicy::class, 'Google_Service_ShoppingContent_ReturnPolicy');
