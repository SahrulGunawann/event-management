<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectoryAnyOrderMatchResults extends \Google\Collection
{
  protected $collection_key = 'trajectoryAnyOrderMatchMetricValues';
  protected $trajectoryAnyOrderMatchMetricValuesType = GoogleCloudAiplatformV1TrajectoryAnyOrderMatchMetricValue::class;
  protected $trajectoryAnyOrderMatchMetricValuesDataType = 'array';

  
  public function setTrajectoryAnyOrderMatchMetricValues($trajectoryAnyOrderMatchMetricValues)
  {
    $this->trajectoryAnyOrderMatchMetricValues = $trajectoryAnyOrderMatchMetricValues;
  }
  
  public function getTrajectoryAnyOrderMatchMetricValues()
  {
    return $this->trajectoryAnyOrderMatchMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectoryAnyOrderMatchResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectoryAnyOrderMatchResults');
