<?php


namespace Google\Service\Container;

class BinaryAuthorization extends \Google\Model
{
  
  public const EVALUATION_MODE_EVALUATION_MODE_UNSPECIFIED = 'EVALUATION_MODE_UNSPECIFIED';
  
  public const EVALUATION_MODE_DISABLED = 'DISABLED';
  
  public const EVALUATION_MODE_PROJECT_SINGLETON_POLICY_ENFORCE = 'PROJECT_SINGLETON_POLICY_ENFORCE';
  
  public $enabled;
  
  public $evaluationMode;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setEvaluationMode($evaluationMode)
  {
    $this->evaluationMode = $evaluationMode;
  }
  
  public function getEvaluationMode()
  {
    return $this->evaluationMode;
  }
}


class_alias(BinaryAuthorization::class, 'Google_Service_Container_BinaryAuthorization');
