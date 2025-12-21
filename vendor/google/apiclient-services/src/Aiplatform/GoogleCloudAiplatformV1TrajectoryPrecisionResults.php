<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectoryPrecisionResults extends \Google\Collection
{
  protected $collection_key = 'trajectoryPrecisionMetricValues';
  protected $trajectoryPrecisionMetricValuesType = GoogleCloudAiplatformV1TrajectoryPrecisionMetricValue::class;
  protected $trajectoryPrecisionMetricValuesDataType = 'array';

  
  public function setTrajectoryPrecisionMetricValues($trajectoryPrecisionMetricValues)
  {
    $this->trajectoryPrecisionMetricValues = $trajectoryPrecisionMetricValues;
  }
  
  public function getTrajectoryPrecisionMetricValues()
  {
    return $this->trajectoryPrecisionMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectoryPrecisionResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectoryPrecisionResults');
