<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FulfillmentInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1FulfillmentInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1FulfillmentSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1FulfillmentInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1FulfillmentSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1FulfillmentInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FulfillmentInput');
