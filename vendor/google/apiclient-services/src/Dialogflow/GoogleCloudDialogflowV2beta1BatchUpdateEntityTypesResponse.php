<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1BatchUpdateEntityTypesResponse extends \Google\Collection
{
  protected $collection_key = 'entityTypes';
  protected $entityTypesType = GoogleCloudDialogflowV2beta1EntityType::class;
  protected $entityTypesDataType = 'array';

  
  public function setEntityTypes($entityTypes)
  {
    $this->entityTypes = $entityTypes;
  }
  
  public function getEntityTypes()
  {
    return $this->entityTypes;
  }
}


class_alias(GoogleCloudDialogflowV2beta1BatchUpdateEntityTypesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1BatchUpdateEntityTypesResponse');
