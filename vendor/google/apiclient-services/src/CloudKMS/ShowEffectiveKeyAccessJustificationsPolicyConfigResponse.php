<?php


namespace Google\Service\CloudKMS;

class ShowEffectiveKeyAccessJustificationsPolicyConfigResponse extends \Google\Model
{
  protected $effectiveKajPolicyType = KeyAccessJustificationsPolicyConfig::class;
  protected $effectiveKajPolicyDataType = '';

  
  public function setEffectiveKajPolicy(KeyAccessJustificationsPolicyConfig $effectiveKajPolicy)
  {
    $this->effectiveKajPolicy = $effectiveKajPolicy;
  }
  
  public function getEffectiveKajPolicy()
  {
    return $this->effectiveKajPolicy;
  }
}


class_alias(ShowEffectiveKeyAccessJustificationsPolicyConfigResponse::class, 'Google_Service_CloudKMS_ShowEffectiveKeyAccessJustificationsPolicyConfigResponse');
