<?php


namespace Google\Service\CloudDeploy;

class DeployParameters extends \Google\Model
{
  
  public $matchTargetLabels;
  
  public $values;

  
  public function setMatchTargetLabels($matchTargetLabels)
  {
    $this->matchTargetLabels = $matchTargetLabels;
  }
  
  public function getMatchTargetLabels()
  {
    return $this->matchTargetLabels;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(DeployParameters::class, 'Google_Service_CloudDeploy_DeployParameters');
