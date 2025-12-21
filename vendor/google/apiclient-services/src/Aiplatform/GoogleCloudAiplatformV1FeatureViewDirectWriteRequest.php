<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewDirectWriteRequest extends \Google\Collection
{
  protected $collection_key = 'dataKeyAndFeatureValues';
  protected $dataKeyAndFeatureValuesType = GoogleCloudAiplatformV1FeatureViewDirectWriteRequestDataKeyAndFeatureValues::class;
  protected $dataKeyAndFeatureValuesDataType = 'array';

  
  public function setDataKeyAndFeatureValues($dataKeyAndFeatureValues)
  {
    $this->dataKeyAndFeatureValues = $dataKeyAndFeatureValues;
  }
  
  public function getDataKeyAndFeatureValues()
  {
    return $this->dataKeyAndFeatureValues;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewDirectWriteRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewDirectWriteRequest');
