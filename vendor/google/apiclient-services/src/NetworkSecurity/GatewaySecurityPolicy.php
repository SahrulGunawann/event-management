<?php


namespace Google\Service\NetworkSecurity;

class GatewaySecurityPolicy extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $name;
  
  public $tlsInspectionPolicy;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTlsInspectionPolicy($tlsInspectionPolicy)
  {
    $this->tlsInspectionPolicy = $tlsInspectionPolicy;
  }
  
  public function getTlsInspectionPolicy()
  {
    return $this->tlsInspectionPolicy;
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


class_alias(GatewaySecurityPolicy::class, 'Google_Service_NetworkSecurity_GatewaySecurityPolicy');
