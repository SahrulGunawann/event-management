<?php


namespace Google\Service\AIPlatformNotebooks;

class SetInstanceAcceleratorRequest extends \Google\Model
{
  
  public $coreCount;
  
  public $type;

  
  public function setCoreCount($coreCount)
  {
    $this->coreCount = $coreCount;
  }
  
  public function getCoreCount()
  {
    return $this->coreCount;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SetInstanceAcceleratorRequest::class, 'Google_Service_AIPlatformNotebooks_SetInstanceAcceleratorRequest');
