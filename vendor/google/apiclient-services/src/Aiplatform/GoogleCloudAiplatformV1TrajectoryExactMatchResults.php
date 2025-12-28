<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectoryExactMatchResults extends \Google\Collection
{
  protected $collection_key = 'trajectoryExactMatchMetricValues';
  protected $trajectoryExactMatchMetricValuesType = GoogleCloudAiplatformV1TrajectoryExactMatchMetricValue::class;
  protected $trajectoryExactMatchMetricValuesDataType = 'array';

  
  public function setTrajectoryExactMatchMetricValues($trajectoryExactMatchMetricValues)
  {
    $this->trajectoryExactMatchMetricValues = $trajectoryExactMatchMetricValues;
  }
  
  public function getTrajectoryExactMatchMetricValues()
  {
    return $this->trajectoryExactMatchMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectoryExactMatchResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectoryExactMatchResults');
