<?php


namespace Google\Service\Iam;

class PolicyDelta extends \Google\Collection
{
  protected $collection_key = 'bindingDeltas';
  protected $bindingDeltasType = BindingDelta::class;
  protected $bindingDeltasDataType = 'array';
  public $bindingDeltas;

  
  public function setBindingDeltas($bindingDeltas)
  {
    $this->bindingDeltas = $bindingDeltas;
  }
  
  public function getBindingDeltas()
  {
    return $this->bindingDeltas;
  }
}


class_alias(PolicyDelta::class, 'Google_Service_Iam_PolicyDelta');
