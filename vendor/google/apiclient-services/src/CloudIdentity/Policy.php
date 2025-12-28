<?php


namespace Google\Service\CloudIdentity;

class Policy extends \Google\Model
{
  
  public const TYPE_POLICY_TYPE_UNSPECIFIED = 'POLICY_TYPE_UNSPECIFIED';
  
  public const TYPE_SYSTEM = 'SYSTEM';
  
  public const TYPE_ADMIN = 'ADMIN';
  
  public $customer;
  
  public $name;
  protected $policyQueryType = PolicyQuery::class;
  protected $policyQueryDataType = '';
  protected $settingType = Setting::class;
  protected $settingDataType = '';
  
  public $type;

  
  public function setCustomer($customer)
  {
    $this->customer = $customer;
  }
  
  public function getCustomer()
  {
    return $this->customer;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicyQuery(PolicyQuery $policyQuery)
  {
    $this->policyQuery = $policyQuery;
  }
  
  public function getPolicyQuery()
  {
    return $this->policyQuery;
  }
  
  public function setSetting(Setting $setting)
  {
    $this->setting = $setting;
  }
  
  public function getSetting()
  {
    return $this->setting;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Policy::class, 'Google_Service_CloudIdentity_Policy');
