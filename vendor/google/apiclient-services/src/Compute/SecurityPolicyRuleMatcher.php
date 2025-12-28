<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleMatcher extends \Google\Model
{
  
  public const VERSIONED_EXPR_SRC_IPS_V1 = 'SRC_IPS_V1';
  protected $configType = SecurityPolicyRuleMatcherConfig::class;
  protected $configDataType = '';
  protected $exprType = Expr::class;
  protected $exprDataType = '';
  protected $exprOptionsType = SecurityPolicyRuleMatcherExprOptions::class;
  protected $exprOptionsDataType = '';
  
  public $versionedExpr;

  
  public function setConfig(SecurityPolicyRuleMatcherConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setExpr(Expr $expr)
  {
    $this->expr = $expr;
  }
  
  public function getExpr()
  {
    return $this->expr;
  }
  
  public function setExprOptions(SecurityPolicyRuleMatcherExprOptions $exprOptions)
  {
    $this->exprOptions = $exprOptions;
  }
  
  public function getExprOptions()
  {
    return $this->exprOptions;
  }
  
  public function setVersionedExpr($versionedExpr)
  {
    $this->versionedExpr = $versionedExpr;
  }
  
  public function getVersionedExpr()
  {
    return $this->versionedExpr;
  }
}


class_alias(SecurityPolicyRuleMatcher::class, 'Google_Service_Compute_SecurityPolicyRuleMatcher');
