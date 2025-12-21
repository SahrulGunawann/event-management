<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectorySingleToolUseResults extends \Google\Collection
{
  protected $collection_key = 'trajectorySingleToolUseMetricValues';
  protected $trajectorySingleToolUseMetricValuesType = GoogleCloudAiplatformV1TrajectorySingleToolUseMetricValue::class;
  protected $trajectorySingleToolUseMetricValuesDataType = 'array';

  
  public function setTrajectorySingleToolUseMetricValues($trajectorySingleToolUseMetricValues)
  {
    $this->trajectorySingleToolUseMetricValues = $trajectorySingleToolUseMetricValues;
  }
  
  public function getTrajectorySingleToolUseMetricValues()
  {
    return $this->trajectorySingleToolUseMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectorySingleToolUseResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectorySingleToolUseResults');
