<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSImageModelServingSpec extends \Google\Collection
{
  protected $collection_key = 'modelThroughputEstimation';
  protected $modelThroughputEstimationType = XPSImageModelServingSpecModelThroughputEstimation::class;
  protected $modelThroughputEstimationDataType = 'array';
  
  public $nodeQps;
  
  public $tfRuntimeVersion;

  
  public function setModelThroughputEstimation($modelThroughputEstimation)
  {
    $this->modelThroughputEstimation = $modelThroughputEstimation;
  }
  
  public function getModelThroughputEstimation()
  {
    return $this->modelThroughputEstimation;
  }
  public function setNodeQps($nodeQps)
  {
    $this->nodeQps = $nodeQps;
  }
  public function getNodeQps()
  {
    return $this->nodeQps;
  }
  
  public function setTfRuntimeVersion($tfRuntimeVersion)
  {
    $this->tfRuntimeVersion = $tfRuntimeVersion;
  }
  
  public function getTfRuntimeVersion()
  {
    return $this->tfRuntimeVersion;
  }
}


class_alias(XPSImageModelServingSpec::class, 'Google_Service_CloudNaturalLanguage_XPSImageModelServingSpec');
