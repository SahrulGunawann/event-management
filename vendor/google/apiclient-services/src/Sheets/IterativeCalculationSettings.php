<?php


namespace Google\Service\Sheets;

class IterativeCalculationSettings extends \Google\Model
{
  
  public $convergenceThreshold;
  
  public $maxIterations;

  public function setConvergenceThreshold($convergenceThreshold)
  {
    $this->convergenceThreshold = $convergenceThreshold;
  }
  public function getConvergenceThreshold()
  {
    return $this->convergenceThreshold;
  }
  
  public function setMaxIterations($maxIterations)
  {
    $this->maxIterations = $maxIterations;
  }
  
  public function getMaxIterations()
  {
    return $this->maxIterations;
  }
}


class_alias(IterativeCalculationSettings::class, 'Google_Service_Sheets_IterativeCalculationSettings');
