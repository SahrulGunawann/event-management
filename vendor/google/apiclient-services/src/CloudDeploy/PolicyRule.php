<?php


namespace Google\Service\CloudDeploy;

class PolicyRule extends \Google\Model
{
  protected $rolloutRestrictionType = RolloutRestriction::class;
  protected $rolloutRestrictionDataType = '';

  
  public function setRolloutRestriction(RolloutRestriction $rolloutRestriction)
  {
    $this->rolloutRestriction = $rolloutRestriction;
  }
  
  public function getRolloutRestriction()
  {
    return $this->rolloutRestriction;
  }
}


class_alias(PolicyRule::class, 'Google_Service_CloudDeploy_PolicyRule');
