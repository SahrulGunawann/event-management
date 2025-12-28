<?php


namespace Google\Service\Compute;

class WafExpressionSetExpression extends \Google\Model
{
  
  public $id;
  
  public $sensitivity;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setSensitivity($sensitivity)
  {
    $this->sensitivity = $sensitivity;
  }
  
  public function getSensitivity()
  {
    return $this->sensitivity;
  }
}


class_alias(WafExpressionSetExpression::class, 'Google_Service_Compute_WafExpressionSetExpression');
