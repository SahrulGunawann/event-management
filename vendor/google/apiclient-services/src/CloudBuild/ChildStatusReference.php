<?php


namespace Google\Service\CloudBuild;

class ChildStatusReference extends \Google\Collection
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TASK_RUN = 'TASK_RUN';
  protected $collection_key = 'whenExpressions';
  
  public $name;
  
  public $pipelineTaskName;
  
  public $type;
  protected $whenExpressionsType = WhenExpression::class;
  protected $whenExpressionsDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPipelineTaskName($pipelineTaskName)
  {
    $this->pipelineTaskName = $pipelineTaskName;
  }
  
  public function getPipelineTaskName()
  {
    return $this->pipelineTaskName;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWhenExpressions($whenExpressions)
  {
    $this->whenExpressions = $whenExpressions;
  }
  
  public function getWhenExpressions()
  {
    return $this->whenExpressions;
  }
}


class_alias(ChildStatusReference::class, 'Google_Service_CloudBuild_ChildStatusReference');
