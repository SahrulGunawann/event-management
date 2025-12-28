<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BleuInput extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = GoogleCloudAiplatformV1BleuInstance::class;
  protected $instancesDataType = 'array';
  protected $metricSpecType = GoogleCloudAiplatformV1BleuSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1BleuSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1BleuInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BleuInput');
