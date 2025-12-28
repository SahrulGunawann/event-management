<?php


namespace Google\Service\YouTube;

class ChannelToStoreLinkDetailsMerchantAffiliateProgramDetails extends \Google\Model
{
  
  public const STATUS_merchantAffiliateProgramStatusUnspecified = 'merchantAffiliateProgramStatusUnspecified';
  
  public const STATUS_merchantAffiliateProgramStatusEligible = 'merchantAffiliateProgramStatusEligible';
  
  public const STATUS_merchantAffiliateProgramStatusActive = 'merchantAffiliateProgramStatusActive';
  
  public const STATUS_merchantAffiliateProgramStatusPaused = 'merchantAffiliateProgramStatusPaused';
  
  public $status;

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ChannelToStoreLinkDetailsMerchantAffiliateProgramDetails::class, 'Google_Service_YouTube_ChannelToStoreLinkDetailsMerchantAffiliateProgramDetails');
