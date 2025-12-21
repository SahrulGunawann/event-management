<?php


namespace Google\Service\Container;

class StandardRolloutPolicy extends \Google\Model
{
  
  public $batchNodeCount;
  
  public $batchPercentage;
  
  public $batchSoakDuration;

  
  public function setBatchNodeCount($batchNodeCount)
  {
    $this->batchNodeCount = $batchNodeCount;
  }
  
  public function getBatchNodeCount()
  {
    return $this->batchNodeCount;
  }
  
  public function setBatchPercentage($batchPercentage)
  {
    $this->batchPercentage = $batchPercentage;
  }
  
  public function getBatchPercentage()
  {
    return $this->batchPercentage;
  }
  
  public function setBatchSoakDuration($batchSoakDuration)
  {
    $this->batchSoakDuration = $batchSoakDuration;
  }
  
  public function getBatchSoakDuration()
  {
    return $this->batchSoakDuration;
  }
}


class_alias(StandardRolloutPolicy::class, 'Google_Service_Container_StandardRolloutPolicy');
