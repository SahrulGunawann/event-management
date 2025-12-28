<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleMatcherExprOptions extends \Google\Model
{
  protected $recaptchaOptionsType = SecurityPolicyRuleMatcherExprOptionsRecaptchaOptions::class;
  protected $recaptchaOptionsDataType = '';

  
  public function setRecaptchaOptions(SecurityPolicyRuleMatcherExprOptionsRecaptchaOptions $recaptchaOptions)
  {
    $this->recaptchaOptions = $recaptchaOptions;
  }
  
  public function getRecaptchaOptions()
  {
    return $this->recaptchaOptions;
  }
}


class_alias(SecurityPolicyRuleMatcherExprOptions::class, 'Google_Service_Compute_SecurityPolicyRuleMatcherExprOptions');
