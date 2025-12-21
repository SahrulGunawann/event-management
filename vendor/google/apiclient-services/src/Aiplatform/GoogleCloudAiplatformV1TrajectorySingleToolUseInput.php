<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectorySingleToolUseInput extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = GoogleCloudAiplatformV1TrajectorySingleToolUseInstance::class;
  protected $instancesDataType = 'array';
  protected $metricSpecType = GoogleCloudAiplatformV1TrajectorySingleToolUseSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1TrajectorySingleToolUseSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectorySingleToolUseInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectorySingleToolUseInput');
