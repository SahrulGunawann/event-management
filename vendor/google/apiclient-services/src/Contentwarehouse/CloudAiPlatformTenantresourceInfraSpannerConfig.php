<?php


namespace Google\Service\Contentwarehouse;

class CloudAiPlatformTenantresourceInfraSpannerConfig extends \Google\Model
{
  protected $createDatabaseOptionsType = CloudAiPlatformTenantresourceInfraSpannerConfigCreateDatabaseOptions::class;
  protected $createDatabaseOptionsDataType = '';
  
  public $kmsKeyReference;
  
  public $sdlBundlePath;
  
  public $spannerBorgServiceAccount;
  
  public $spannerLocalNamePrefix;
  
  public $spannerNamespace;
  
  public $spannerUniverse;

  
  public function setCreateDatabaseOptions(CloudAiPlatformTenantresourceInfraSpannerConfigCreateDatabaseOptions $createDatabaseOptions)
  {
    $this->createDatabaseOptions = $createDatabaseOptions;
  }
  
  public function getCreateDatabaseOptions()
  {
    return $this->createDatabaseOptions;
  }
  
  public function setKmsKeyReference($kmsKeyReference)
  {
    $this->kmsKeyReference = $kmsKeyReference;
  }
  
  public function getKmsKeyReference()
  {
    return $this->kmsKeyReference;
  }
  
  public function setSdlBundlePath($sdlBundlePath)
  {
    $this->sdlBundlePath = $sdlBundlePath;
  }
  
  public function getSdlBundlePath()
  {
    return $this->sdlBundlePath;
  }
  
  public function setSpannerBorgServiceAccount($spannerBorgServiceAccount)
  {
    $this->spannerBorgServiceAccount = $spannerBorgServiceAccount;
  }
  
  public function getSpannerBorgServiceAccount()
  {
    return $this->spannerBorgServiceAccount;
  }
  
  public function setSpannerLocalNamePrefix($spannerLocalNamePrefix)
  {
    $this->spannerLocalNamePrefix = $spannerLocalNamePrefix;
  }
  
  public function getSpannerLocalNamePrefix()
  {
    return $this->spannerLocalNamePrefix;
  }
  
  public function setSpannerNamespace($spannerNamespace)
  {
    $this->spannerNamespace = $spannerNamespace;
  }
  
  public function getSpannerNamespace()
  {
    return $this->spannerNamespace;
  }
  
  public function setSpannerUniverse($spannerUniverse)
  {
    $this->spannerUniverse = $spannerUniverse;
  }
  
  public function getSpannerUniverse()
  {
    return $this->spannerUniverse;
  }
}


class_alias(CloudAiPlatformTenantresourceInfraSpannerConfig::class, 'Google_Service_Contentwarehouse_CloudAiPlatformTenantresourceInfraSpannerConfig');
