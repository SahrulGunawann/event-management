<?php


namespace Google\Service\GKEHub;

class BinaryAuthorizationConfig extends \Google\Collection
{
  protected $collection_key = 'policyBindings';
  
  public $evaluationMode;
  protected $policyBindingsType = PolicyBinding::class;
  protected $policyBindingsDataType = 'array';

  
  public function setEvaluationMode($evaluationMode)
  {
    $this->evaluationMode = $evaluationMode;
  }
  
  public function getEvaluationMode()
  {
    return $this->evaluationMode;
  }
  
  public function setPolicyBindings($policyBindings)
  {
    $this->policyBindings = $policyBindings;
  }
  
  public function getPolicyBindings()
  {
    return $this->policyBindings;
  }
}


class_alias(BinaryAuthorizationConfig::class, 'Google_Service_GKEHub_BinaryAuthorizationConfig');
