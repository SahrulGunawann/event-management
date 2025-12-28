<?php


namespace Google\Service\ServiceControl;

class ReportRequest extends \Google\Collection
{
  protected $collection_key = 'operations';
  protected $operationsType = AttributeContext::class;
  protected $operationsDataType = 'array';
  
  public $serviceConfigId;

  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
  
  public function setServiceConfigId($serviceConfigId)
  {
    $this->serviceConfigId = $serviceConfigId;
  }
  
  public function getServiceConfigId()
  {
    return $this->serviceConfigId;
  }
}


class_alias(ReportRequest::class, 'Google_Service_ServiceControl_ReportRequest');
