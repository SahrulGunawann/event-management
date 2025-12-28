<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVideoTrainingOperationMetadata extends \Google\Model
{
  
  public $trainCostMilliNodeHour;

  
  public function setTrainCostMilliNodeHour($trainCostMilliNodeHour)
  {
    $this->trainCostMilliNodeHour = $trainCostMilliNodeHour;
  }
  
  public function getTrainCostMilliNodeHour()
  {
    return $this->trainCostMilliNodeHour;
  }
}


class_alias(XPSVideoTrainingOperationMetadata::class, 'Google_Service_CloudNaturalLanguage_XPSVideoTrainingOperationMetadata');
