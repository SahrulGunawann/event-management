<?php


namespace Google\Service\DataprocMetastore;

class CdcConfig extends \Google\Model
{
  
  public $bucket;
  
  public $password;
  
  public $reverseProxySubnet;
  
  public $rootPath;
  
  public $subnetIpRange;
  
  public $username;
  
  public $vpcNetwork;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setReverseProxySubnet($reverseProxySubnet)
  {
    $this->reverseProxySubnet = $reverseProxySubnet;
  }
  
  public function getReverseProxySubnet()
  {
    return $this->reverseProxySubnet;
  }
  
  public function setRootPath($rootPath)
  {
    $this->rootPath = $rootPath;
  }
  
  public function getRootPath()
  {
    return $this->rootPath;
  }
  
  public function setSubnetIpRange($subnetIpRange)
  {
    $this->subnetIpRange = $subnetIpRange;
  }
  
  public function getSubnetIpRange()
  {
    return $this->subnetIpRange;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
  
  public function setVpcNetwork($vpcNetwork)
  {
    $this->vpcNetwork = $vpcNetwork;
  }
  
  public function getVpcNetwork()
  {
    return $this->vpcNetwork;
  }
}


class_alias(CdcConfig::class, 'Google_Service_DataprocMetastore_CdcConfig');
