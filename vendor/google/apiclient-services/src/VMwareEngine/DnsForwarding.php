<?php


namespace Google\Service\VMwareEngine;

class DnsForwarding extends \Google\Collection
{
  protected $collection_key = 'forwardingRules';
  
  public $createTime;
  protected $forwardingRulesType = ForwardingRule::class;
  protected $forwardingRulesDataType = 'array';
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setForwardingRules($forwardingRules)
  {
    $this->forwardingRules = $forwardingRules;
  }
  
  public function getForwardingRules()
  {
    return $this->forwardingRules;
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


class_alias(DnsForwarding::class, 'Google_Service_VMwareEngine_DnsForwarding');
