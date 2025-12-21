<?php


namespace Google\Service\Compute;

class SecurityPolicyRulePreconfiguredWafConfigExclusion extends \Google\Collection
{
  protected $collection_key = 'targetRuleIds';
  protected $requestCookiesToExcludeType = SecurityPolicyRulePreconfiguredWafConfigExclusionFieldParams::class;
  protected $requestCookiesToExcludeDataType = 'array';
  protected $requestHeadersToExcludeType = SecurityPolicyRulePreconfiguredWafConfigExclusionFieldParams::class;
  protected $requestHeadersToExcludeDataType = 'array';
  protected $requestQueryParamsToExcludeType = SecurityPolicyRulePreconfiguredWafConfigExclusionFieldParams::class;
  protected $requestQueryParamsToExcludeDataType = 'array';
  protected $requestUrisToExcludeType = SecurityPolicyRulePreconfiguredWafConfigExclusionFieldParams::class;
  protected $requestUrisToExcludeDataType = 'array';
  
  public $targetRuleIds;
  
  public $targetRuleSet;

  
  public function setRequestCookiesToExclude($requestCookiesToExclude)
  {
    $this->requestCookiesToExclude = $requestCookiesToExclude;
  }
  
  public function getRequestCookiesToExclude()
  {
    return $this->requestCookiesToExclude;
  }
  
  public function setRequestHeadersToExclude($requestHeadersToExclude)
  {
    $this->requestHeadersToExclude = $requestHeadersToExclude;
  }
  
  public function getRequestHeadersToExclude()
  {
    return $this->requestHeadersToExclude;
  }
  
  public function setRequestQueryParamsToExclude($requestQueryParamsToExclude)
  {
    $this->requestQueryParamsToExclude = $requestQueryParamsToExclude;
  }
  
  public function getRequestQueryParamsToExclude()
  {
    return $this->requestQueryParamsToExclude;
  }
  
  public function setRequestUrisToExclude($requestUrisToExclude)
  {
    $this->requestUrisToExclude = $requestUrisToExclude;
  }
  
  public function getRequestUrisToExclude()
  {
    return $this->requestUrisToExclude;
  }
  
  public function setTargetRuleIds($targetRuleIds)
  {
    $this->targetRuleIds = $targetRuleIds;
  }
  
  public function getTargetRuleIds()
  {
    return $this->targetRuleIds;
  }
  
  public function setTargetRuleSet($targetRuleSet)
  {
    $this->targetRuleSet = $targetRuleSet;
  }
  
  public function getTargetRuleSet()
  {
    return $this->targetRuleSet;
  }
}


class_alias(SecurityPolicyRulePreconfiguredWafConfigExclusion::class, 'Google_Service_Compute_SecurityPolicyRulePreconfiguredWafConfigExclusion');
