<?php


namespace Google\Service\Iam;

class LintPolicyRequest extends \Google\Model
{
  protected $conditionType = Expr::class;
  protected $conditionDataType = '';
  public $condition;
  
  public $fullResourceName;

  
  public function setCondition(Expr $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
}


class_alias(LintPolicyRequest::class, 'Google_Service_Iam_LintPolicyRequest');
