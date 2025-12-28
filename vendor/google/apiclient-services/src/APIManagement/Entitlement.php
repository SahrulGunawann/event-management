<?php


namespace Google\Service\APIManagement;

class Entitlement extends \Google\Model
{
  
  public $apiObservationEntitled;
  
  public $billingProjectNumber;
  
  public $createTime;
  
  public $name;
  
  public $updateTime;

  
  public function setApiObservationEntitled($apiObservationEntitled)
  {
    $this->apiObservationEntitled = $apiObservationEntitled;
  }
  
  public function getApiObservationEntitled()
  {
    return $this->apiObservationEntitled;
  }
  
  public function setBillingProjectNumber($billingProjectNumber)
  {
    $this->billingProjectNumber = $billingProjectNumber;
  }
  
  public function getBillingProjectNumber()
  {
    return $this->billingProjectNumber;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Entitlement::class, 'Google_Service_APIManagement_Entitlement');
