<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ToolParameterKeyMatchResults extends \Google\Collection
{
  protected $collection_key = 'toolParameterKeyMatchMetricValues';
  protected $toolParameterKeyMatchMetricValuesType = GoogleCloudAiplatformV1ToolParameterKeyMatchMetricValue::class;
  protected $toolParameterKeyMatchMetricValuesDataType = 'array';

  
  public function setToolParameterKeyMatchMetricValues($toolParameterKeyMatchMetricValues)
  {
    $this->toolParameterKeyMatchMetricValues = $toolParameterKeyMatchMetricValues;
  }
  
  public function getToolParameterKeyMatchMetricValues()
  {
    return $this->toolParameterKeyMatchMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1ToolParameterKeyMatchResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolParameterKeyMatchResults');
