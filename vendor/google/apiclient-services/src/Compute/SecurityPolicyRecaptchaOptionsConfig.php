<?php


namespace Google\Service\Compute;

class SecurityPolicyRecaptchaOptionsConfig extends \Google\Model
{
  
  public $redirectSiteKey;

  
  public function setRedirectSiteKey($redirectSiteKey)
  {
    $this->redirectSiteKey = $redirectSiteKey;
  }
  
  public function getRedirectSiteKey()
  {
    return $this->redirectSiteKey;
  }
}


class_alias(SecurityPolicyRecaptchaOptionsConfig::class, 'Google_Service_Compute_SecurityPolicyRecaptchaOptionsConfig');
