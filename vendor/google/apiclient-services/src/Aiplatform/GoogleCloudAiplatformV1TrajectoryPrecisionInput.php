<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectoryPrecisionInput extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = GoogleCloudAiplatformV1TrajectoryPrecisionInstance::class;
  protected $instancesDataType = 'array';
  protected $metricSpecType = GoogleCloudAiplatformV1TrajectoryPrecisionSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1TrajectoryPrecisionSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectoryPrecisionInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectoryPrecisionInput');
