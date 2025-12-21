<?php


namespace Google\Service\AnalyticsData;

class Metric extends \Google\Model
{
  
  public $expression;
  
  public $invisible;
  
  public $name;

  
  public function setExpression($expression)
  {
    $this->expression = $expression;
  }
  
  public function getExpression()
  {
    return $this->expression;
  }
  
  public function setInvisible($invisible)
  {
    $this->invisible = $invisible;
  }
  
  public function getInvisible()
  {
    return $this->invisible;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Metric::class, 'Google_Service_AnalyticsData_Metric');
