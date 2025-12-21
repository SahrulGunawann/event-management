<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTuningTrial extends \Google\Model
{
  protected $modelStructureType = XPSTablesModelStructure::class;
  protected $modelStructureDataType = '';
  protected $trainingObjectivePointType = XPSTrainingObjectivePoint::class;
  protected $trainingObjectivePointDataType = '';

  
  public function setModelStructure(XPSTablesModelStructure $modelStructure)
  {
    $this->modelStructure = $modelStructure;
  }
  
  public function getModelStructure()
  {
    return $this->modelStructure;
  }
  
  public function setTrainingObjectivePoint(XPSTrainingObjectivePoint $trainingObjectivePoint)
  {
    $this->trainingObjectivePoint = $trainingObjectivePoint;
  }
  
  public function getTrainingObjectivePoint()
  {
    return $this->trainingObjectivePoint;
  }
}


class_alias(XPSTuningTrial::class, 'Google_Service_CloudNaturalLanguage_XPSTuningTrial');
