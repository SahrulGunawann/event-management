<?php


namespace Google\Service\DisplayVideo;

class FirstPartyAndPartnerAudienceTargetingSetting extends \Google\Model
{
  
  public const RECENCY_RECENCY_NO_LIMIT = 'RECENCY_NO_LIMIT';
  
  public const RECENCY_RECENCY_1_MINUTE = 'RECENCY_1_MINUTE';
  
  public const RECENCY_RECENCY_5_MINUTES = 'RECENCY_5_MINUTES';
  
  public const RECENCY_RECENCY_10_MINUTES = 'RECENCY_10_MINUTES';
  
  public const RECENCY_RECENCY_15_MINUTES = 'RECENCY_15_MINUTES';
  
  public const RECENCY_RECENCY_30_MINUTES = 'RECENCY_30_MINUTES';
  
  public const RECENCY_RECENCY_1_HOUR = 'RECENCY_1_HOUR';
  
  public const RECENCY_RECENCY_2_HOURS = 'RECENCY_2_HOURS';
  
  public const RECENCY_RECENCY_3_HOURS = 'RECENCY_3_HOURS';
  
  public const RECENCY_RECENCY_6_HOURS = 'RECENCY_6_HOURS';
  
  public const RECENCY_RECENCY_12_HOURS = 'RECENCY_12_HOURS';
  
  public const RECENCY_RECENCY_1_DAY = 'RECENCY_1_DAY';
  
  public const RECENCY_RECENCY_2_DAYS = 'RECENCY_2_DAYS';
  
  public const RECENCY_RECENCY_3_DAYS = 'RECENCY_3_DAYS';
  
  public const RECENCY_RECENCY_5_DAYS = 'RECENCY_5_DAYS';
  
  public const RECENCY_RECENCY_7_DAYS = 'RECENCY_7_DAYS';
  
  public const RECENCY_RECENCY_10_DAYS = 'RECENCY_10_DAYS';
  
  public const RECENCY_RECENCY_14_DAYS = 'RECENCY_14_DAYS';
  
  public const RECENCY_RECENCY_15_DAYS = 'RECENCY_15_DAYS';
  
  public const RECENCY_RECENCY_21_DAYS = 'RECENCY_21_DAYS';
  
  public const RECENCY_RECENCY_28_DAYS = 'RECENCY_28_DAYS';
  
  public const RECENCY_RECENCY_30_DAYS = 'RECENCY_30_DAYS';
  
  public const RECENCY_RECENCY_40_DAYS = 'RECENCY_40_DAYS';
  
  public const RECENCY_RECENCY_45_DAYS = 'RECENCY_45_DAYS';
  
  public const RECENCY_RECENCY_60_DAYS = 'RECENCY_60_DAYS';
  
  public const RECENCY_RECENCY_90_DAYS = 'RECENCY_90_DAYS';
  
  public const RECENCY_RECENCY_120_DAYS = 'RECENCY_120_DAYS';
  
  public const RECENCY_RECENCY_180_DAYS = 'RECENCY_180_DAYS';
  
  public const RECENCY_RECENCY_270_DAYS = 'RECENCY_270_DAYS';
  
  public const RECENCY_RECENCY_365_DAYS = 'RECENCY_365_DAYS';
  
  public $firstPartyAndPartnerAudienceId;
  
  public $recency;

  
  public function setFirstPartyAndPartnerAudienceId($firstPartyAndPartnerAudienceId)
  {
    $this->firstPartyAndPartnerAudienceId = $firstPartyAndPartnerAudienceId;
  }
  
  public function getFirstPartyAndPartnerAudienceId()
  {
    return $this->firstPartyAndPartnerAudienceId;
  }
  
  public function setRecency($recency)
  {
    $this->recency = $recency;
  }
  
  public function getRecency()
  {
    return $this->recency;
  }
}


class_alias(FirstPartyAndPartnerAudienceTargetingSetting::class, 'Google_Service_DisplayVideo_FirstPartyAndPartnerAudienceTargetingSetting');
