<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1Property extends \Google\Model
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


class_alias(GoogleCloudSecuritycenterV1Property::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1Property');
