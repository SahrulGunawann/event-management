<?php


namespace Google\Service\Monitoring;

class CloudFunctionV2Target extends \Google\Model
{
  protected $cloudRunRevisionType = MonitoredResource::class;
  protected $cloudRunRevisionDataType = '';
  
  public $name;

  
  public function setCloudRunRevision(MonitoredResource $cloudRunRevision)
  {
    $this->cloudRunRevision = $cloudRunRevision;
  }
  
  public function getCloudRunRevision()
  {
    return $this->cloudRunRevision;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(CloudFunctionV2Target::class, 'Google_Service_Monitoring_CloudFunctionV2Target');
