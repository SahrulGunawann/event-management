<?php


namespace Google\Service\MyBusinessVerifications;

class VoiceOfMerchantState extends \Google\Model
{
  protected $complyWithGuidelinesType = ComplyWithGuidelines::class;
  protected $complyWithGuidelinesDataType = '';
  
  public $hasBusinessAuthority;
  
  public $hasVoiceOfMerchant;
  protected $resolveOwnershipConflictType = ResolveOwnershipConflict::class;
  protected $resolveOwnershipConflictDataType = '';
  protected $verifyType = Verify::class;
  protected $verifyDataType = '';
  protected $waitForVoiceOfMerchantType = WaitForVoiceOfMerchant::class;
  protected $waitForVoiceOfMerchantDataType = '';

  
  public function setComplyWithGuidelines(ComplyWithGuidelines $complyWithGuidelines)
  {
    $this->complyWithGuidelines = $complyWithGuidelines;
  }
  
  public function getComplyWithGuidelines()
  {
    return $this->complyWithGuidelines;
  }
  
  public function setHasBusinessAuthority($hasBusinessAuthority)
  {
    $this->hasBusinessAuthority = $hasBusinessAuthority;
  }
  
  public function getHasBusinessAuthority()
  {
    return $this->hasBusinessAuthority;
  }
  
  public function setHasVoiceOfMerchant($hasVoiceOfMerchant)
  {
    $this->hasVoiceOfMerchant = $hasVoiceOfMerchant;
  }
  
  public function getHasVoiceOfMerchant()
  {
    return $this->hasVoiceOfMerchant;
  }
  
  public function setResolveOwnershipConflict(ResolveOwnershipConflict $resolveOwnershipConflict)
  {
    $this->resolveOwnershipConflict = $resolveOwnershipConflict;
  }
  
  public function getResolveOwnershipConflict()
  {
    return $this->resolveOwnershipConflict;
  }
  
  public function setVerify(Verify $verify)
  {
    $this->verify = $verify;
  }
  
  public function getVerify()
  {
    return $this->verify;
  }
  
  public function setWaitForVoiceOfMerchant(WaitForVoiceOfMerchant $waitForVoiceOfMerchant)
  {
    $this->waitForVoiceOfMerchant = $waitForVoiceOfMerchant;
  }
  
  public function getWaitForVoiceOfMerchant()
  {
    return $this->waitForVoiceOfMerchant;
  }
}


class_alias(VoiceOfMerchantState::class, 'Google_Service_MyBusinessVerifications_VoiceOfMerchantState');
