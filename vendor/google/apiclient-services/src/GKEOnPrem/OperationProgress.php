<?php


namespace Google\Service\GKEOnPrem;

class OperationProgress extends \Google\Collection
{
  protected $collection_key = 'stages';
  protected $stagesType = OperationStage::class;
  protected $stagesDataType = 'array';

  
  public function setStages($stages)
  {
    $this->stages = $stages;
  }
  
  public function getStages()
  {
    return $this->stages;
  }
}


class_alias(OperationProgress::class, 'Google_Service_GKEOnPrem_OperationProgress');
