<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExactMatchResults extends \Google\Collection
{
  protected $collection_key = 'exactMatchMetricValues';
  protected $exactMatchMetricValuesType = GoogleCloudAiplatformV1ExactMatchMetricValue::class;
  protected $exactMatchMetricValuesDataType = 'array';

  
  public function setExactMatchMetricValues($exactMatchMetricValues)
  {
    $this->exactMatchMetricValues = $exactMatchMetricValues;
  }
  
  public function getExactMatchMetricValues()
  {
    return $this->exactMatchMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1ExactMatchResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExactMatchResults');
