<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ReportInstanceStatusRequest extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $instanceUid;
  
  public $reportTime;
  protected $resourcesType = GoogleCloudApigeeV1ResourceStatus::class;
  protected $resourcesDataType = 'array';

  
  public function setInstanceUid($instanceUid)
  {
    $this->instanceUid = $instanceUid;
  }
  
  public function getInstanceUid()
  {
    return $this->instanceUid;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(GoogleCloudApigeeV1ReportInstanceStatusRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ReportInstanceStatusRequest');
