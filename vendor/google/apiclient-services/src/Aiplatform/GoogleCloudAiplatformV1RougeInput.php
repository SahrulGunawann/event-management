<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RougeInput extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = GoogleCloudAiplatformV1RougeInstance::class;
  protected $instancesDataType = 'array';
  protected $metricSpecType = GoogleCloudAiplatformV1RougeSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1RougeSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1RougeInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RougeInput');
