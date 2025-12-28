<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecRange extends \Google\Model
{
  
  public $high;
  
  public $low;

  
  public function setHigh($high)
  {
    $this->high = $high;
  }
  
  public function getHigh()
  {
    return $this->high;
  }
  
  public function setLow($low)
  {
    $this->low = $low;
  }
  
  public function getLow()
  {
    return $this->low;
  }
}


class_alias(GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecRange::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecRange');
