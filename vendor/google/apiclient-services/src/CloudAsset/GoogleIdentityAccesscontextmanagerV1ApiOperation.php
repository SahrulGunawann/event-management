<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1ApiOperation extends \Google\Collection
{
  protected $collection_key = 'methodSelectors';
  protected $methodSelectorsType = GoogleIdentityAccesscontextmanagerV1MethodSelector::class;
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


class_alias(GoogleIdentityAccesscontextmanagerV1ApiOperation::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1ApiOperation');
