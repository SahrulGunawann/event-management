<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadFeatureValuesResponseEntityView extends \Google\Collection
{
  protected $collection_key = 'data';
  protected $dataType = GoogleCloudAiplatformV1ReadFeatureValuesResponseEntityViewData::class;
  protected $dataDataType = 'array';
  
  public $entityId;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
}


class_alias(GoogleCloudAiplatformV1ReadFeatureValuesResponseEntityView::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadFeatureValuesResponseEntityView');
