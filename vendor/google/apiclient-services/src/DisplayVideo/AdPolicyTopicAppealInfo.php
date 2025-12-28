<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicAppealInfo extends \Google\Model
{
  
  public const APPEAL_TYPE_AD_POLICY_APPEAL_TYPE_UNKNOWN = 'AD_POLICY_APPEAL_TYPE_UNKNOWN';
  
  public const APPEAL_TYPE_SELF_SERVICE_APPEAL = 'SELF_SERVICE_APPEAL';
  
  public const APPEAL_TYPE_APPEAL_FORM = 'APPEAL_FORM';
  
  public $appealFormLink;
  
  public $appealType;

  
  public function setAppealFormLink($appealFormLink)
  {
    $this->appealFormLink = $appealFormLink;
  }
  
  public function getAppealFormLink()
  {
    return $this->appealFormLink;
  }
  
  public function setAppealType($appealType)
  {
    $this->appealType = $appealType;
  }
  
  public function getAppealType()
  {
    return $this->appealType;
  }
}


class_alias(AdPolicyTopicAppealInfo::class, 'Google_Service_DisplayVideo_AdPolicyTopicAppealInfo');
