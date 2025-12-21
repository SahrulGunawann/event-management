<?php


namespace Google\Service\Iam;

class GoogleIamV1PolicyDelta extends \Google\Collection
{
  protected $collection_key = 'bindingDeltas';
  protected $bindingDeltasType = GoogleIamV1BindingDelta::class;
  protected $bindingDeltasDataType = 'array';

  
  public function setBindingDeltas($bindingDeltas)
  {
    $this->bindingDeltas = $bindingDeltas;
  }
  
  public function getBindingDeltas()
  {
    return $this->bindingDeltas;
  }
}


class_alias(GoogleIamV1PolicyDelta::class, 'Google_Service_Iam_GoogleIamV1PolicyDelta');
