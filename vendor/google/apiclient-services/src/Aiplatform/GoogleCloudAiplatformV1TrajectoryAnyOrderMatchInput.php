<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectoryAnyOrderMatchInput extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = GoogleCloudAiplatformV1TrajectoryAnyOrderMatchInstance::class;
  protected $instancesDataType = 'array';
  protected $metricSpecType = GoogleCloudAiplatformV1TrajectoryAnyOrderMatchSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1TrajectoryAnyOrderMatchSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectoryAnyOrderMatchInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectoryAnyOrderMatchInput');
