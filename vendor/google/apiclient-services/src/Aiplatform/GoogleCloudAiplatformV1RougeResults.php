<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RougeResults extends \Google\Collection
{
  protected $collection_key = 'rougeMetricValues';
  protected $rougeMetricValuesType = GoogleCloudAiplatformV1RougeMetricValue::class;
  protected $rougeMetricValuesDataType = 'array';

  
  public function setRougeMetricValues($rougeMetricValues)
  {
    $this->rougeMetricValues = $rougeMetricValues;
  }
  
  public function getRougeMetricValues()
  {
    return $this->rougeMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1RougeResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RougeResults');
