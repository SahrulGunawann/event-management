<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Attribution extends \Google\Collection
{
  protected $collection_key = 'outputIndex';
  
  public $approximationError;
  
  public $baselineOutputValue;
  
  public $featureAttributions;
  
  public $instanceOutputValue;
  
  public $outputDisplayName;
  
  public $outputIndex;
  
  public $outputName;

  public function setApproximationError($approximationError)
  {
    $this->approximationError = $approximationError;
  }
  public function getApproximationError()
  {
    return $this->approximationError;
  }
  public function setBaselineOutputValue($baselineOutputValue)
  {
    $this->baselineOutputValue = $baselineOutputValue;
  }
  public function getBaselineOutputValue()
  {
    return $this->baselineOutputValue;
  }
  
  public function setFeatureAttributions($featureAttributions)
  {
    $this->featureAttributions = $featureAttributions;
  }
  
  public function getFeatureAttributions()
  {
    return $this->featureAttributions;
  }
  public function setInstanceOutputValue($instanceOutputValue)
  {
    $this->instanceOutputValue = $instanceOutputValue;
  }
  public function getInstanceOutputValue()
  {
    return $this->instanceOutputValue;
  }
  
  public function setOutputDisplayName($outputDisplayName)
  {
    $this->outputDisplayName = $outputDisplayName;
  }
  
  public function getOutputDisplayName()
  {
    return $this->outputDisplayName;
  }
  
  public function setOutputIndex($outputIndex)
  {
    $this->outputIndex = $outputIndex;
  }
  
  public function getOutputIndex()
  {
    return $this->outputIndex;
  }
  
  public function setOutputName($outputName)
  {
    $this->outputName = $outputName;
  }
  
  public function getOutputName()
  {
    return $this->outputName;
  }
}


class_alias(GoogleCloudAiplatformV1Attribution::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Attribution');
