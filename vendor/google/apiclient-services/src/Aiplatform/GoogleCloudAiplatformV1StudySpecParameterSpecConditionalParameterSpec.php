<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpec extends \Google\Model
{
  protected $parameterSpecType = GoogleCloudAiplatformV1StudySpecParameterSpec::class;
  protected $parameterSpecDataType = '';
  protected $parentCategoricalValuesType = GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpecCategoricalValueCondition::class;
  protected $parentCategoricalValuesDataType = '';
  protected $parentDiscreteValuesType = GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpecDiscreteValueCondition::class;
  protected $parentDiscreteValuesDataType = '';
  protected $parentIntValuesType = GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpecIntValueCondition::class;
  protected $parentIntValuesDataType = '';

  
  public function setParameterSpec(GoogleCloudAiplatformV1StudySpecParameterSpec $parameterSpec)
  {
    $this->parameterSpec = $parameterSpec;
  }
  
  public function getParameterSpec()
  {
    return $this->parameterSpec;
  }
  
  public function setParentCategoricalValues(GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpecCategoricalValueCondition $parentCategoricalValues)
  {
    $this->parentCategoricalValues = $parentCategoricalValues;
  }
  
  public function getParentCategoricalValues()
  {
    return $this->parentCategoricalValues;
  }
  
  public function setParentDiscreteValues(GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpecDiscreteValueCondition $parentDiscreteValues)
  {
    $this->parentDiscreteValues = $parentDiscreteValues;
  }
  
  public function getParentDiscreteValues()
  {
    return $this->parentDiscreteValues;
  }
  
  public function setParentIntValues(GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpecIntValueCondition $parentIntValues)
  {
    $this->parentIntValues = $parentIntValues;
  }
  
  public function getParentIntValues()
  {
    return $this->parentIntValues;
  }
}


class_alias(GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpec');
