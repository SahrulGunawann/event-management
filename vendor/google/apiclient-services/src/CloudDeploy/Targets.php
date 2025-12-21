<?php


namespace Google\Service\CloudDeploy;

class Targets extends \Google\Model
{
  
  public $destinationTargetId;
  
  public $sourceTargetId;

  
  public function setDestinationTargetId($destinationTargetId)
  {
    $this->destinationTargetId = $destinationTargetId;
  }
  
  public function getDestinationTargetId()
  {
    return $this->destinationTargetId;
  }
  
  public function setSourceTargetId($sourceTargetId)
  {
    $this->sourceTargetId = $sourceTargetId;
  }
  
  public function getSourceTargetId()
  {
    return $this->sourceTargetId;
  }
}


class_alias(Targets::class, 'Google_Service_CloudDeploy_Targets');
