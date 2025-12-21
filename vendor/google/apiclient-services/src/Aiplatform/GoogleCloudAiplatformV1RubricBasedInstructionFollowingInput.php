<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RubricBasedInstructionFollowingInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1RubricBasedInstructionFollowingInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1RubricBasedInstructionFollowingSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1RubricBasedInstructionFollowingInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1RubricBasedInstructionFollowingSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1RubricBasedInstructionFollowingInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RubricBasedInstructionFollowingInput');
