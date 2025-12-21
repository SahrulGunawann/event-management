<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectoryInOrderMatchResults extends \Google\Collection
{
  protected $collection_key = 'trajectoryInOrderMatchMetricValues';
  protected $trajectoryInOrderMatchMetricValuesType = GoogleCloudAiplatformV1TrajectoryInOrderMatchMetricValue::class;
  protected $trajectoryInOrderMatchMetricValuesDataType = 'array';

  
  public function setTrajectoryInOrderMatchMetricValues($trajectoryInOrderMatchMetricValues)
  {
    $this->trajectoryInOrderMatchMetricValues = $trajectoryInOrderMatchMetricValues;
  }
  
  public function getTrajectoryInOrderMatchMetricValues()
  {
    return $this->trajectoryInOrderMatchMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectoryInOrderMatchResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectoryInOrderMatchResults');
