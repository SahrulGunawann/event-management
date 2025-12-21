<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecParameterSpec extends \Google\Collection
{
  
  public const SCALE_TYPE_SCALE_TYPE_UNSPECIFIED = 'SCALE_TYPE_UNSPECIFIED';
  
  public const SCALE_TYPE_UNIT_LINEAR_SCALE = 'UNIT_LINEAR_SCALE';
  
  public const SCALE_TYPE_UNIT_LOG_SCALE = 'UNIT_LOG_SCALE';
  
  public const SCALE_TYPE_UNIT_REVERSE_LOG_SCALE = 'UNIT_REVERSE_LOG_SCALE';
  protected $collection_key = 'conditionalParameterSpecs';
  protected $categoricalValueSpecType = GoogleCloudAiplatformV1StudySpecParameterSpecCategoricalValueSpec::class;
  protected $categoricalValueSpecDataType = '';
  protected $conditionalParameterSpecsType = GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpec::class;
  protected $conditionalParameterSpecsDataType = 'array';
  protected $discreteValueSpecType = GoogleCloudAiplatformV1StudySpecParameterSpecDiscreteValueSpec::class;
  protected $discreteValueSpecDataType = '';
  protected $doubleValueSpecType = GoogleCloudAiplatformV1StudySpecParameterSpecDoubleValueSpec::class;
  protected $doubleValueSpecDataType = '';
  protected $integerValueSpecType = GoogleCloudAiplatformV1StudySpecParameterSpecIntegerValueSpec::class;
  protected $integerValueSpecDataType = '';
  
  public $parameterId;
  
  public $scaleType;

  
  public function setCategoricalValueSpec(GoogleCloudAiplatformV1StudySpecParameterSpecCategoricalValueSpec $categoricalValueSpec)
  {
    $this->categoricalValueSpec = $categoricalValueSpec;
  }
  
  public function getCategoricalValueSpec()
  {
    return $this->categoricalValueSpec;
  }
  
  public function setConditionalParameterSpecs($conditionalParameterSpecs)
  {
    $this->conditionalParameterSpecs = $conditionalParameterSpecs;
  }
  
  public function getConditionalParameterSpecs()
  {
    return $this->conditionalParameterSpecs;
  }
  
  public function setDiscreteValueSpec(GoogleCloudAiplatformV1StudySpecParameterSpecDiscreteValueSpec $discreteValueSpec)
  {
    $this->discreteValueSpec = $discreteValueSpec;
  }
  
  public function getDiscreteValueSpec()
  {
    return $this->discreteValueSpec;
  }
  
  public function setDoubleValueSpec(GoogleCloudAiplatformV1StudySpecParameterSpecDoubleValueSpec $doubleValueSpec)
  {
    $this->doubleValueSpec = $doubleValueSpec;
  }
  
  public function getDoubleValueSpec()
  {
    return $this->doubleValueSpec;
  }
  
  public function setIntegerValueSpec(GoogleCloudAiplatformV1StudySpecParameterSpecIntegerValueSpec $integerValueSpec)
  {
    $this->integerValueSpec = $integerValueSpec;
  }
  
  public function getIntegerValueSpec()
  {
    return $this->integerValueSpec;
  }
  
  public function setParameterId($parameterId)
  {
    $this->parameterId = $parameterId;
  }
  
  public function getParameterId()
  {
    return $this->parameterId;
  }
  
  public function setScaleType($scaleType)
  {
    $this->scaleType = $scaleType;
  }
  
  public function getScaleType()
  {
    return $this->scaleType;
  }
}


class_alias(GoogleCloudAiplatformV1StudySpecParameterSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecParameterSpec');
