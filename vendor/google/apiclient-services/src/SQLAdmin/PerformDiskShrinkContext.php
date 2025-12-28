<?php


namespace Google\Service\SQLAdmin;

class PerformDiskShrinkContext extends \Google\Model
{
  
  public $targetSizeGb;

  
  public function setTargetSizeGb($targetSizeGb)
  {
    $this->targetSizeGb = $targetSizeGb;
  }
  
  public function getTargetSizeGb()
  {
    return $this->targetSizeGb;
  }
}


class_alias(PerformDiskShrinkContext::class, 'Google_Service_SQLAdmin_PerformDiskShrinkContext');
