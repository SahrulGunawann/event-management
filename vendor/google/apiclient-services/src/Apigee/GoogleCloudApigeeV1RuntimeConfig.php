<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1RuntimeConfig extends \Google\Model
{
  
  public $analyticsBucket;
  
  public $name;
  
  public $tenantProjectId;
  
  public $traceBucket;

  
  public function setAnalyticsBucket($analyticsBucket)
  {
    $this->analyticsBucket = $analyticsBucket;
  }
  
  public function getAnalyticsBucket()
  {
    return $this->analyticsBucket;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTenantProjectId($tenantProjectId)
  {
    $this->tenantProjectId = $tenantProjectId;
  }
  
  public function getTenantProjectId()
  {
    return $this->tenantProjectId;
  }
  
  public function setTraceBucket($traceBucket)
  {
    $this->traceBucket = $traceBucket;
  }
  
  public function getTraceBucket()
  {
    return $this->traceBucket;
  }
}


class_alias(GoogleCloudApigeeV1RuntimeConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1RuntimeConfig');
