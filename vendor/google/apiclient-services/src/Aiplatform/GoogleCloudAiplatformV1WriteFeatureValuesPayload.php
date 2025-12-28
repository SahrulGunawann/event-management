<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1WriteFeatureValuesPayload extends \Google\Model
{
  
  public $entityId;
  protected $featureValuesType = GoogleCloudAiplatformV1FeatureValue::class;
  protected $featureValuesDataType = 'map';

  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
  
  public function setFeatureValues($featureValues)
  {
    $this->featureValues = $featureValues;
  }
  
  public function getFeatureValues()
  {
    return $this->featureValues;
  }
}


class_alias(GoogleCloudAiplatformV1WriteFeatureValuesPayload::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1WriteFeatureValuesPayload');
