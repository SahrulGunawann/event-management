<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ToolNameMatchResults extends \Google\Collection
{
  protected $collection_key = 'toolNameMatchMetricValues';
  protected $toolNameMatchMetricValuesType = GoogleCloudAiplatformV1ToolNameMatchMetricValue::class;
  protected $toolNameMatchMetricValuesDataType = 'array';

  
  public function setToolNameMatchMetricValues($toolNameMatchMetricValues)
  {
    $this->toolNameMatchMetricValues = $toolNameMatchMetricValues;
  }
  
  public function getToolNameMatchMetricValues()
  {
    return $this->toolNameMatchMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1ToolNameMatchResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolNameMatchResults');
