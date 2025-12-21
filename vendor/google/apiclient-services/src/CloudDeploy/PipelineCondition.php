<?php


namespace Google\Service\CloudDeploy;

class PipelineCondition extends \Google\Model
{
  protected $pipelineReadyConditionType = PipelineReadyCondition::class;
  protected $pipelineReadyConditionDataType = '';
  protected $targetsPresentConditionType = TargetsPresentCondition::class;
  protected $targetsPresentConditionDataType = '';
  protected $targetsTypeConditionType = TargetsTypeCondition::class;
  protected $targetsTypeConditionDataType = '';

  
  public function setPipelineReadyCondition(PipelineReadyCondition $pipelineReadyCondition)
  {
    $this->pipelineReadyCondition = $pipelineReadyCondition;
  }
  
  public function getPipelineReadyCondition()
  {
    return $this->pipelineReadyCondition;
  }
  
  public function setTargetsPresentCondition(TargetsPresentCondition $targetsPresentCondition)
  {
    $this->targetsPresentCondition = $targetsPresentCondition;
  }
  
  public function getTargetsPresentCondition()
  {
    return $this->targetsPresentCondition;
  }
  
  public function setTargetsTypeCondition(TargetsTypeCondition $targetsTypeCondition)
  {
    $this->targetsTypeCondition = $targetsTypeCondition;
  }
  
  public function getTargetsTypeCondition()
  {
    return $this->targetsTypeCondition;
  }
}


class_alias(PipelineCondition::class, 'Google_Service_CloudDeploy_PipelineCondition');
