<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleRedirectOptions extends \Google\Model
{
  public const TYPE_EXTERNAL_302 = 'EXTERNAL_302';
  public const TYPE_GOOGLE_RECAPTCHA = 'GOOGLE_RECAPTCHA';
  
  public $target;
  
  public $type;

  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SecurityPolicyRuleRedirectOptions::class, 'Google_Service_Compute_SecurityPolicyRuleRedirectOptions');
