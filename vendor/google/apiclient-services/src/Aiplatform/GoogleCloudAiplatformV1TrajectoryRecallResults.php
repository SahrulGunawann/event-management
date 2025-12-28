<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectoryRecallResults extends \Google\Collection
{
  protected $collection_key = 'trajectoryRecallMetricValues';
  protected $trajectoryRecallMetricValuesType = GoogleCloudAiplatformV1TrajectoryRecallMetricValue::class;
  protected $trajectoryRecallMetricValuesDataType = 'array';

  
  public function setTrajectoryRecallMetricValues($trajectoryRecallMetricValues)
  {
    $this->trajectoryRecallMetricValues = $trajectoryRecallMetricValues;
  }
  
  public function getTrajectoryRecallMetricValues()
  {
    return $this->trajectoryRecallMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectoryRecallResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectoryRecallResults');
