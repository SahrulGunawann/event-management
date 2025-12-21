<?php


namespace Google\Service\DataFusion;

class Accelerator extends \Google\Model
{
  
  public const ACCELERATOR_TYPE_ACCELERATOR_TYPE_UNSPECIFIED = 'ACCELERATOR_TYPE_UNSPECIFIED';
  
  public const ACCELERATOR_TYPE_CDC = 'CDC';
  
  public const ACCELERATOR_TYPE_HEALTHCARE = 'HEALTHCARE';
  
  public const ACCELERATOR_TYPE_CCAI_INSIGHTS = 'CCAI_INSIGHTS';
  
  public const ACCELERATOR_TYPE_CLOUDSEARCH = 'CLOUDSEARCH';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public $acceleratorType;
  
  public $state;

  
  public function setAcceleratorType($acceleratorType)
  {
    $this->acceleratorType = $acceleratorType;
  }
  
  public function getAcceleratorType()
  {
    return $this->acceleratorType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Accelerator::class, 'Google_Service_DataFusion_Accelerator');
