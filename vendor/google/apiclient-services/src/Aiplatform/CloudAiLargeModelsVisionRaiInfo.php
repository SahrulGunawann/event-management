<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionRaiInfo extends \Google\Collection
{
  protected $collection_key = 'scores';
  
  public $blockedEntities;
  protected $detectedLabelsType = CloudAiLargeModelsVisionRaiInfoDetectedLabels::class;
  protected $detectedLabelsDataType = 'array';
  
  public $modelName;
  
  public $raiCategories;
  
  public $scores;

  
  public function setBlockedEntities($blockedEntities)
  {
    $this->blockedEntities = $blockedEntities;
  }
  
  public function getBlockedEntities()
  {
    return $this->blockedEntities;
  }
  
  public function setDetectedLabels($detectedLabels)
  {
    $this->detectedLabels = $detectedLabels;
  }
  
  public function getDetectedLabels()
  {
    return $this->detectedLabels;
  }
  
  public function setModelName($modelName)
  {
    $this->modelName = $modelName;
  }
  
  public function getModelName()
  {
    return $this->modelName;
  }
  
  public function setRaiCategories($raiCategories)
  {
    $this->raiCategories = $raiCategories;
  }
  
  public function getRaiCategories()
  {
    return $this->raiCategories;
  }
  
  public function setScores($scores)
  {
    $this->scores = $scores;
  }
  
  public function getScores()
  {
    return $this->scores;
  }
}


class_alias(CloudAiLargeModelsVisionRaiInfo::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionRaiInfo');
