<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecSliceConfig extends \Google\Model
{
  
  public $allValues;
  protected $rangeType = GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecRange::class;
  protected $rangeDataType = '';
  protected $valueType = GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecValue::class;
  protected $valueDataType = '';

  
  public function setAllValues($allValues)
  {
    $this->allValues = $allValues;
  }
  
  public function getAllValues()
  {
    return $this->allValues;
  }
  
  public function setRange(GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setValue(GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecSliceConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecSliceConfig');
