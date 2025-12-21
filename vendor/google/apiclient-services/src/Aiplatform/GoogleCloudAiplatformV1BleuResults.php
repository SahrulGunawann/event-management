<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BleuResults extends \Google\Collection
{
  protected $collection_key = 'bleuMetricValues';
  protected $bleuMetricValuesType = GoogleCloudAiplatformV1BleuMetricValue::class;
  protected $bleuMetricValuesDataType = 'array';

  
  public function setBleuMetricValues($bleuMetricValues)
  {
    $this->bleuMetricValues = $bleuMetricValues;
  }
  
  public function getBleuMetricValues()
  {
    return $this->bleuMetricValues;
  }
}


class_alias(GoogleCloudAiplatformV1BleuResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BleuResults');
