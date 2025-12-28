<?php


namespace Google\Service\CertificateManager;

class GclbTarget extends \Google\Collection
{
  protected $collection_key = 'ipConfigs';
  protected $ipConfigsType = IpConfig::class;
  protected $ipConfigsDataType = 'array';
  
  public $targetHttpsProxy;
  
  public $targetSslProxy;

  
  public function setIpConfigs($ipConfigs)
  {
    $this->ipConfigs = $ipConfigs;
  }
  
  public function getIpConfigs()
  {
    return $this->ipConfigs;
  }
  
  public function setTargetHttpsProxy($targetHttpsProxy)
  {
    $this->targetHttpsProxy = $targetHttpsProxy;
  }
  
  public function getTargetHttpsProxy()
  {
    return $this->targetHttpsProxy;
  }
  
  public function setTargetSslProxy($targetSslProxy)
  {
    $this->targetSslProxy = $targetSslProxy;
  }
  
  public function getTargetSslProxy()
  {
    return $this->targetSslProxy;
  }
}


class_alias(GclbTarget::class, 'Google_Service_CertificateManager_GclbTarget');
