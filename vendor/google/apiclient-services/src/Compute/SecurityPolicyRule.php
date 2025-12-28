<?php


namespace Google\Service\Compute;

class SecurityPolicyRule extends \Google\Model
{
  
  public $action;
  
  public $description;
  protected $headerActionType = SecurityPolicyRuleHttpHeaderAction::class;
  protected $headerActionDataType = '';
  
  public $kind;
  protected $matchType = SecurityPolicyRuleMatcher::class;
  protected $matchDataType = '';
  protected $networkMatchType = SecurityPolicyRuleNetworkMatcher::class;
  protected $networkMatchDataType = '';
  protected $preconfiguredWafConfigType = SecurityPolicyRulePreconfiguredWafConfig::class;
  protected $preconfiguredWafConfigDataType = '';
  
  public $preview;
  
  public $priority;
  protected $rateLimitOptionsType = SecurityPolicyRuleRateLimitOptions::class;
  protected $rateLimitOptionsDataType = '';
  protected $redirectOptionsType = SecurityPolicyRuleRedirectOptions::class;
  protected $redirectOptionsDataType = '';

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHeaderAction(SecurityPolicyRuleHttpHeaderAction $headerAction)
  {
    $this->headerAction = $headerAction;
  }
  
  public function getHeaderAction()
  {
    return $this->headerAction;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMatch(SecurityPolicyRuleMatcher $match)
  {
    $this->match = $match;
  }
  
  public function getMatch()
  {
    return $this->match;
  }
  
  public function setNetworkMatch(SecurityPolicyRuleNetworkMatcher $networkMatch)
  {
    $this->networkMatch = $networkMatch;
  }
  
  public function getNetworkMatch()
  {
    return $this->networkMatch;
  }
  
  public function setPreconfiguredWafConfig(SecurityPolicyRulePreconfiguredWafConfig $preconfiguredWafConfig)
  {
    $this->preconfiguredWafConfig = $preconfiguredWafConfig;
  }
  
  public function getPreconfiguredWafConfig()
  {
    return $this->preconfiguredWafConfig;
  }
  
  public function setPreview($preview)
  {
    $this->preview = $preview;
  }
  
  public function getPreview()
  {
    return $this->preview;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setRateLimitOptions(SecurityPolicyRuleRateLimitOptions $rateLimitOptions)
  {
    $this->rateLimitOptions = $rateLimitOptions;
  }
  
  public function getRateLimitOptions()
  {
    return $this->rateLimitOptions;
  }
  
  public function setRedirectOptions(SecurityPolicyRuleRedirectOptions $redirectOptions)
  {
    $this->redirectOptions = $redirectOptions;
  }
  
  public function getRedirectOptions()
  {
    return $this->redirectOptions;
  }
}


class_alias(SecurityPolicyRule::class, 'Google_Service_Compute_SecurityPolicyRule');
