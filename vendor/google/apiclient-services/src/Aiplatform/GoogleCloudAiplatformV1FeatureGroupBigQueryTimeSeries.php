<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureGroupBigQueryTimeSeries extends \Google\Model
{
  
  public $timestampColumn;

  
  public function setTimestampColumn($timestampColumn)
  {
    $this->timestampColumn = $timestampColumn;
  }
  
  public function getTimestampColumn()
  {
    return $this->timestampColumn;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureGroupBigQueryTimeSeries::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureGroupBigQueryTimeSeries');
