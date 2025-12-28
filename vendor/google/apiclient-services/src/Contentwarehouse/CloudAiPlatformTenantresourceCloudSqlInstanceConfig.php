<?php


namespace Google\Service\Contentwarehouse;

class CloudAiPlatformTenantresourceCloudSqlInstanceConfig extends \Google\Collection
{
  protected $collection_key = 'mdbRolesForCorpAccess';
  
  public $cloudSqlInstanceConnectionName;
  
  public $cloudSqlInstanceName;
  
  public $kmsKeyReference;
  
  public $mdbRolesForCorpAccess;
  
  public $slmInstanceName;
  
  public $slmInstanceTemplate;
  
  public $slmInstanceType;

  
  public function setCloudSqlInstanceConnectionName($cloudSqlInstanceConnectionName)
  {
    $this->cloudSqlInstanceConnectionName = $cloudSqlInstanceConnectionName;
  }
  
  public function getCloudSqlInstanceConnectionName()
  {
    return $this->cloudSqlInstanceConnectionName;
  }
  
  public function setCloudSqlInstanceName($cloudSqlInstanceName)
  {
    $this->cloudSqlInstanceName = $cloudSqlInstanceName;
  }
  
  public function getCloudSqlInstanceName()
  {
    return $this->cloudSqlInstanceName;
  }
  
  public function setKmsKeyReference($kmsKeyReference)
  {
    $this->kmsKeyReference = $kmsKeyReference;
  }
  
  public function getKmsKeyReference()
  {
    return $this->kmsKeyReference;
  }
  
  public function setMdbRolesForCorpAccess($mdbRolesForCorpAccess)
  {
    $this->mdbRolesForCorpAccess = $mdbRolesForCorpAccess;
  }
  
  public function getMdbRolesForCorpAccess()
  {
    return $this->mdbRolesForCorpAccess;
  }
  
  public function setSlmInstanceName($slmInstanceName)
  {
    $this->slmInstanceName = $slmInstanceName;
  }
  
  public function getSlmInstanceName()
  {
    return $this->slmInstanceName;
  }
  
  public function setSlmInstanceTemplate($slmInstanceTemplate)
  {
    $this->slmInstanceTemplate = $slmInstanceTemplate;
  }
  
  public function getSlmInstanceTemplate()
  {
    return $this->slmInstanceTemplate;
  }
  
  public function setSlmInstanceType($slmInstanceType)
  {
    $this->slmInstanceType = $slmInstanceType;
  }
  
  public function getSlmInstanceType()
  {
    return $this->slmInstanceType;
  }
}


class_alias(CloudAiPlatformTenantresourceCloudSqlInstanceConfig::class, 'Google_Service_Contentwarehouse_CloudAiPlatformTenantresourceCloudSqlInstanceConfig');
