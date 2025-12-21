<?php


namespace Google\Service\OSConfig;

class PatchRollout extends \Google\Model
{
  protected $disruptionBudgetType = FixedOrPercent::class;
  protected $disruptionBudgetDataType = '';
  
  public $mode;

  
  public function setDisruptionBudget(FixedOrPercent $disruptionBudget)
  {
    $this->disruptionBudget = $disruptionBudget;
  }
  
  public function getDisruptionBudget()
  {
    return $this->disruptionBudget;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(PatchRollout::class, 'Google_Service_OSConfig_PatchRollout');
