<?php


namespace Google\Service\AccessContextManager;

class ApiOperation extends \Google\Collection
{
  protected $collection_key = 'methodSelectors';
  protected $methodSelectorsType = MethodSelector::class;
  protected $methodSelectorsDataType = 'array';
  
  public $serviceName;

  
  public function setMethodSelectors($methodSelectors)
  {
    $this->methodSelectors = $methodSelectors;
  }
  
  public function getMethodSelectors()
  {
    return $this->methodSelectors;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
}


class_alias(ApiOperation::class, 'Google_Service_AccessContextManager_ApiOperation');
