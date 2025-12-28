<?php


namespace Google\Service\VMMigrationService;

class VmwareSourceDetails extends \Google\Model
{
  
  public $password;
  
  public $resolvedVcenterHost;
  
  public $thumbprint;
  
  public $username;
  
  public $vcenterIp;

  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setResolvedVcenterHost($resolvedVcenterHost)
  {
    $this->resolvedVcenterHost = $resolvedVcenterHost;
  }
  
  public function getResolvedVcenterHost()
  {
    return $this->resolvedVcenterHost;
  }
  
  public function setThumbprint($thumbprint)
  {
    $this->thumbprint = $thumbprint;
  }
  
  public function getThumbprint()
  {
    return $this->thumbprint;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
  
  public function setVcenterIp($vcenterIp)
  {
    $this->vcenterIp = $vcenterIp;
  }
  
  public function getVcenterIp()
  {
    return $this->vcenterIp;
  }
}


class_alias(VmwareSourceDetails::class, 'Google_Service_VMMigrationService_VmwareSourceDetails');
