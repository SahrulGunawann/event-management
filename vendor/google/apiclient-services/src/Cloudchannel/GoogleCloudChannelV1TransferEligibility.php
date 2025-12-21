<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1TransferEligibility extends \Google\Model
{
  
  public const INELIGIBILITY_REASON_REASON_UNSPECIFIED = 'REASON_UNSPECIFIED';
  
  public const INELIGIBILITY_REASON_PENDING_TOS_ACCEPTANCE = 'PENDING_TOS_ACCEPTANCE';
  
  public const INELIGIBILITY_REASON_SKU_NOT_ELIGIBLE = 'SKU_NOT_ELIGIBLE';
  
  public const INELIGIBILITY_REASON_SKU_SUSPENDED = 'SKU_SUSPENDED';
  
  public const INELIGIBILITY_REASON_CHANNEL_PARTNER_NOT_AUTHORIZED_FOR_SKU = 'CHANNEL_PARTNER_NOT_AUTHORIZED_FOR_SKU';
  
  public $description;
  
  public $ineligibilityReason;
  
  public $isEligible;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setIneligibilityReason($ineligibilityReason)
  {
    $this->ineligibilityReason = $ineligibilityReason;
  }
  
  public function getIneligibilityReason()
  {
    return $this->ineligibilityReason;
  }
  
  public function setIsEligible($isEligible)
  {
    $this->isEligible = $isEligible;
  }
  
  public function getIsEligible()
  {
    return $this->isEligible;
  }
}


class_alias(GoogleCloudChannelV1TransferEligibility::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1TransferEligibility');
