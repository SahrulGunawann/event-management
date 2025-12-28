<?php


namespace Google\Service\Contentwarehouse;

class CloudAiPlatformTenantresourceGcsBucketConfig extends \Google\Collection
{
  protected $collection_key = 'viewers';
  
  public $admins;
  
  public $bucketName;
  
  public $entityName;
  
  public $kmsKeyReference;
  
  public $ttlDays;
  
  public $viewers;

  
  public function setAdmins($admins)
  {
    $this->admins = $admins;
  }
  
  public function getAdmins()
  {
    return $this->admins;
  }
  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
  
  public function setEntityName($entityName)
  {
    $this->entityName = $entityName;
  }
  
  public function getEntityName()
  {
    return $this->entityName;
  }
  
  public function setKmsKeyReference($kmsKeyReference)
  {
    $this->kmsKeyReference = $kmsKeyReference;
  }
  
  public function getKmsKeyReference()
  {
    return $this->kmsKeyReference;
  }
  
  public function setTtlDays($ttlDays)
  {
    $this->ttlDays = $ttlDays;
  }
  
  public function getTtlDays()
  {
    return $this->ttlDays;
  }
  
  public function setViewers($viewers)
  {
    $this->viewers = $viewers;
  }
  
  public function getViewers()
  {
    return $this->viewers;
  }
}


class_alias(CloudAiPlatformTenantresourceGcsBucketConfig::class, 'Google_Service_Contentwarehouse_CloudAiPlatformTenantresourceGcsBucketConfig');
