<?php


namespace Google\Service\Compute;

class SecurityPolicyRulePreconfiguredWafConfigExclusionFieldParams extends \Google\Model
{
  
  public const OP_CONTAINS = 'CONTAINS';
  
  public const OP_ENDS_WITH = 'ENDS_WITH';
  
  public const OP_EQUALS = 'EQUALS';
  
  public const OP_EQUALS_ANY = 'EQUALS_ANY';
  
  public const OP_STARTS_WITH = 'STARTS_WITH';
  
  public $op;
  
  public $val;

  
  public function setOp($op)
  {
    $this->op = $op;
  }
  
  public function getOp()
  {
    return $this->op;
  }
  
  public function setVal($val)
  {
    $this->val = $val;
  }
  
  public function getVal()
  {
    return $this->val;
  }
}


class_alias(SecurityPolicyRulePreconfiguredWafConfigExclusionFieldParams::class, 'Google_Service_Compute_SecurityPolicyRulePreconfiguredWafConfigExclusionFieldParams');
