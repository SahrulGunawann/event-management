<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeleteFeatureValuesRequestSelectEntity extends \Google\Model
{
  protected $entityIdSelectorType = GoogleCloudAiplatformV1EntityIdSelector::class;
  protected $entityIdSelectorDataType = '';

  
  public function setEntityIdSelector(GoogleCloudAiplatformV1EntityIdSelector $entityIdSelector)
  {
    $this->entityIdSelector = $entityIdSelector;
  }
  
  public function getEntityIdSelector()
  {
    return $this->entityIdSelector;
  }
}


class_alias(GoogleCloudAiplatformV1DeleteFeatureValuesRequestSelectEntity::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeleteFeatureValuesRequestSelectEntity');
