<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelEvaluationSliceSlice extends \Google\Model
{
  
  public $dimension;
  protected $sliceSpecType = GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpec::class;
  protected $sliceSpecDataType = '';
  
  public $value;

  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setSliceSpec(GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpec $sliceSpec)
  {
    $this->sliceSpec = $sliceSpec;
  }
  
  public function getSliceSpec()
  {
    return $this->sliceSpec;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudAiplatformV1ModelEvaluationSliceSlice::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelEvaluationSliceSlice');
