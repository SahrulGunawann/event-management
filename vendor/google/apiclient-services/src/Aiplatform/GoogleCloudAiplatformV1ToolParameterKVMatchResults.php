<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ToolParameterKVMatchResults extends \Google\Collection
{
  protected $collection_key = 'toolParameterKvMatchMetricValues';
  protected $toolParameterKvMatchMetricValuesType = GoogleCloudAiplatformV1ToolParameterKVMatchMetricValue::class;
  protected $toolParameterKvMatchMetricValuesDataType = 'array';

  
  public function setToolParameterKvMatchMetricValues($toolParameterKvMatchMetricValues)
  {
    $this->toolParameterKvMatchMetricValues = $toolParameterKvMatchMetricValues;
  }
  
  public function getToolParameterKvMatchMetricValues()
  {
    return $this->toolParameterKvMatchMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1ToolParameterKVMatchResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolParameterKVMatchResults');
