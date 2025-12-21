<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleMatcherExprOptionsRecaptchaOptions extends \Google\Collection
{
  protected $collection_key = 'sessionTokenSiteKeys';
  
  public $actionTokenSiteKeys;
  
  public $sessionTokenSiteKeys;

  
  public function setActionTokenSiteKeys($actionTokenSiteKeys)
  {
    $this->actionTokenSiteKeys = $actionTokenSiteKeys;
  }
  
  public function getActionTokenSiteKeys()
  {
    return $this->actionTokenSiteKeys;
  }
  
  public function setSessionTokenSiteKeys($sessionTokenSiteKeys)
  {
    $this->sessionTokenSiteKeys = $sessionTokenSiteKeys;
  }
  
  public function getSessionTokenSiteKeys()
  {
    return $this->sessionTokenSiteKeys;
  }
}


class_alias(SecurityPolicyRuleMatcherExprOptionsRecaptchaOptions::class, 'Google_Service_Compute_SecurityPolicyRuleMatcherExprOptionsRecaptchaOptions');
