<?php


namespace Google\Service\Compute;

class ResourceCommitment extends \Google\Model
{
  public const TYPE_ACCELERATOR = 'ACCELERATOR';
  public const TYPE_LOCAL_SSD = 'LOCAL_SSD';
  public const TYPE_MEMORY = 'MEMORY';
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  public const TYPE_VCPU = 'VCPU';
  
  public $acceleratorType;
  
  public $amount;
  
  public $type;

  
  public function setAcceleratorType($acceleratorType)
  {
    $this->acceleratorType = $acceleratorType;
  }
  
  public function getAcceleratorType()
  {
    return $this->acceleratorType;
  }
  
  public function setAmount($amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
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


class_alias(ResourceCommitment::class, 'Google_Service_Compute_ResourceCommitment');
