<?php


namespace Google\Service\CloudCommercePartnerProcurementService;

class Account extends \Google\Collection
{
  
  public const STATE_ACCOUNT_STATE_UNSPECIFIED = 'ACCOUNT_STATE_UNSPECIFIED';
  
  public const STATE_ACCOUNT_ACTIVATION_REQUESTED = 'ACCOUNT_ACTIVATION_REQUESTED';
  
  public const STATE_ACCOUNT_ACTIVE = 'ACCOUNT_ACTIVE';
  protected $collection_key = 'approvals';
  protected $approvalsType = Approval::class;
  protected $approvalsDataType = 'array';
  
  public $createTime;
  
  public $inputProperties;
  
  public $name;
  
  public $provider;
  
  public $resellerParentBillingAccount;
  
  public $state;
  
  public $updateTime;

  
  public function setApprovals($approvals)
  {
    $this->approvals = $approvals;
  }
  
  public function getApprovals()
  {
    return $this->approvals;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setInputProperties($inputProperties)
  {
    $this->inputProperties = $inputProperties;
  }
  
  public function getInputProperties()
  {
    return $this->inputProperties;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
  
  public function setResellerParentBillingAccount($resellerParentBillingAccount)
  {
    $this->resellerParentBillingAccount = $resellerParentBillingAccount;
  }
  
  public function getResellerParentBillingAccount()
  {
    return $this->resellerParentBillingAccount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Account::class, 'Google_Service_CloudCommercePartnerProcurementService_Account');
