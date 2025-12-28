<?php


namespace Google\Service\OracleDatabase;

class OdbSubnet extends \Google\Model
{
  
  public const PURPOSE_PURPOSE_UNSPECIFIED = 'PURPOSE_UNSPECIFIED';
  
  public const PURPOSE_CLIENT_SUBNET = 'CLIENT_SUBNET';
  
  public const PURPOSE_BACKUP_SUBNET = 'BACKUP_SUBNET';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_TERMINATING = 'TERMINATING';
  
  public const STATE_FAILED = 'FAILED';
  
  public $cidrRange;
  
  public $createTime;
  
  public $labels;
  
  public $name;
  
  public $purpose;
  
  public $state;

  
  public function setCidrRange($cidrRange)
  {
    $this->cidrRange = $cidrRange;
  }
  
  public function getCidrRange()
  {
    return $this->cidrRange;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPurpose($purpose)
  {
    $this->purpose = $purpose;
  }
  
  public function getPurpose()
  {
    return $this->purpose;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(OdbSubnet::class, 'Google_Service_OracleDatabase_OdbSubnet');
