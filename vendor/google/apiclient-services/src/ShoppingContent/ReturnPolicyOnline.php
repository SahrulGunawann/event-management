<?php


namespace Google\Service\ShoppingContent;

class ReturnPolicyOnline extends \Google\Collection
{
  protected $collection_key = 'returnReasonCategoryInfo';
  
  public $countries;
  
  public $itemConditions;
  
  public $label;
  
  public $name;
  protected $policyType = ReturnPolicyOnlinePolicy::class;
  protected $policyDataType = '';
  protected $restockingFeeType = ReturnPolicyOnlineRestockingFee::class;
  protected $restockingFeeDataType = '';
  
  public $returnMethods;
  
  public $returnPolicyId;
  
  public $returnPolicyUri;
  protected $returnReasonCategoryInfoType = ReturnPolicyOnlineReturnReasonCategoryInfo::class;
  protected $returnReasonCategoryInfoDataType = 'array';

  
  public function setCountries($countries)
  {
    $this->countries = $countries;
  }
  
  public function getCountries()
  {
    return $this->countries;
  }
  
  public function setItemConditions($itemConditions)
  {
    $this->itemConditions = $itemConditions;
  }
  
  public function getItemConditions()
  {
    return $this->itemConditions;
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
  
  public function setPolicy(ReturnPolicyOnlinePolicy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setRestockingFee(ReturnPolicyOnlineRestockingFee $restockingFee)
  {
    $this->restockingFee = $restockingFee;
  }
  
  public function getRestockingFee()
  {
    return $this->restockingFee;
  }
  
  public function setReturnMethods($returnMethods)
  {
    $this->returnMethods = $returnMethods;
  }
  
  public function getReturnMethods()
  {
    return $this->returnMethods;
  }
  
  public function setReturnPolicyId($returnPolicyId)
  {
    $this->returnPolicyId = $returnPolicyId;
  }
  
  public function getReturnPolicyId()
  {
    return $this->returnPolicyId;
  }
  
  public function setReturnPolicyUri($returnPolicyUri)
  {
    $this->returnPolicyUri = $returnPolicyUri;
  }
  
  public function getReturnPolicyUri()
  {
    return $this->returnPolicyUri;
  }
  
  public function setReturnReasonCategoryInfo($returnReasonCategoryInfo)
  {
    $this->returnReasonCategoryInfo = $returnReasonCategoryInfo;
  }
  
  public function getReturnReasonCategoryInfo()
  {
    return $this->returnReasonCategoryInfo;
  }
}


class_alias(ReturnPolicyOnline::class, 'Google_Service_ShoppingContent_ReturnPolicyOnline');
