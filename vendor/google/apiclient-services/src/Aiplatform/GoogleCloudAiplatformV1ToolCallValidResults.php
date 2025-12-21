<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ToolCallValidResults extends \Google\Collection
{
  protected $collection_key = 'toolCallValidMetricValues';
  protected $toolCallValidMetricValuesType = GoogleCloudAiplatformV1ToolCallValidMetricValue::class;
  protected $toolCallValidMetricValuesDataType = 'array';

  
  public function setToolCallValidMetricValues($toolCallValidMetricValues)
  {
    $this->toolCallValidMetricValues = $toolCallValidMetricValues;
  }
  
  public function getToolCallValidMetricValues()
  {
    return $this->toolCallValidMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1ToolCallValidResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolCallValidResults');
