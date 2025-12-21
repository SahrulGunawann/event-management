<?php


namespace Google\Service\CloudBuild;

class SkippedTask extends \Google\Collection
{
  protected $collection_key = 'whenExpressions';
  
  public $name;
  
  public $reason;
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
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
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


class_alias(SkippedTask::class, 'Google_Service_CloudBuild_SkippedTask');
