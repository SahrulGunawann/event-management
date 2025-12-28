<?php


namespace Google\Service\SecurityPosture;

class Property extends \Google\Model
{
  
  public $name;
  protected $valueExpressionType = Expr::class;
  protected $valueExpressionDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValueExpression(Expr $valueExpression)
  {
    $this->valueExpression = $valueExpression;
  }
  
  public function getValueExpression()
  {
    return $this->valueExpression;
  }
}


class_alias(Property::class, 'Google_Service_SecurityPosture_Property');
