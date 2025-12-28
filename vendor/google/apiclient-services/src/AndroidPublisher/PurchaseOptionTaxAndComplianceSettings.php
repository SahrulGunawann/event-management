<?php


namespace Google\Service\AndroidPublisher;

class PurchaseOptionTaxAndComplianceSettings extends \Google\Model
{
  public const WITHDRAWAL_RIGHT_TYPE_WITHDRAWAL_RIGHT_TYPE_UNSPECIFIED = 'WITHDRAWAL_RIGHT_TYPE_UNSPECIFIED';
  public const WITHDRAWAL_RIGHT_TYPE_WITHDRAWAL_RIGHT_DIGITAL_CONTENT = 'WITHDRAWAL_RIGHT_DIGITAL_CONTENT';
  public const WITHDRAWAL_RIGHT_TYPE_WITHDRAWAL_RIGHT_SERVICE = 'WITHDRAWAL_RIGHT_SERVICE';
  
  public $withdrawalRightType;

  
  public function setWithdrawalRightType($withdrawalRightType)
  {
    $this->withdrawalRightType = $withdrawalRightType;
  }
  
  public function getWithdrawalRightType()
  {
    return $this->withdrawalRightType;
  }
}


class_alias(PurchaseOptionTaxAndComplianceSettings::class, 'Google_Service_AndroidPublisher_PurchaseOptionTaxAndComplianceSettings');
