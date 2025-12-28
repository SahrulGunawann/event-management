<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionRaiInfoDetectedLabels extends \Google\Collection
{
  protected $collection_key = 'entities';
  protected $entitiesType = CloudAiLargeModelsVisionRaiInfoDetectedLabelsEntity::class;
  protected $entitiesDataType = 'array';
  
  public $raiCategory;

  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setRaiCategory($raiCategory)
  {
    $this->raiCategory = $raiCategory;
  }
  
  public function getRaiCategory()
  {
    return $this->raiCategory;
  }
}


class_alias(CloudAiLargeModelsVisionRaiInfoDetectedLabels::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionRaiInfoDetectedLabels');
