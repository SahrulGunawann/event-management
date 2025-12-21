<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEntry extends \Google\Collection
{
  
  public const POLICY_DECISION_TYPE_AD_POLICY_DECISION_TYPE_UNKNOWN = 'AD_POLICY_DECISION_TYPE_UNKNOWN';
  
  public const POLICY_DECISION_TYPE_PURSUANT_TO_NOTICE = 'PURSUANT_TO_NOTICE';
  
  public const POLICY_DECISION_TYPE_GOOGLE_INVESTIGATION = 'GOOGLE_INVESTIGATION';
  
  public const POLICY_ENFORCEMENT_MEANS_AD_POLICY_ENFORCEMENT_MEANS_UNKNOWN = 'AD_POLICY_ENFORCEMENT_MEANS_UNKNOWN';
  
  public const POLICY_ENFORCEMENT_MEANS_AUTOMATED = 'AUTOMATED';
  
  public const POLICY_ENFORCEMENT_MEANS_HUMAN_REVIEW = 'HUMAN_REVIEW';
  
  public const POLICY_TOPIC_TYPE_AD_POLICY_TOPIC_ENTRY_TYPE_UNKNOWN = 'AD_POLICY_TOPIC_ENTRY_TYPE_UNKNOWN';
  
  public const POLICY_TOPIC_TYPE_PROHIBITED = 'PROHIBITED';
  
  public const POLICY_TOPIC_TYPE_FULLY_LIMITED = 'FULLY_LIMITED';
  
  public const POLICY_TOPIC_TYPE_LIMITED = 'LIMITED';
  
  public const POLICY_TOPIC_TYPE_DESCRIPTIVE = 'DESCRIPTIVE';
  
  public const POLICY_TOPIC_TYPE_BROADENING = 'BROADENING';
  
  public const POLICY_TOPIC_TYPE_AREA_OF_INTEREST_ONLY = 'AREA_OF_INTEREST_ONLY';
  protected $collection_key = 'policyTopicEvidences';
  protected $appealInfoType = AdPolicyTopicAppealInfo::class;
  protected $appealInfoDataType = '';
  
  public $helpCenterLink;
  
  public $policyDecisionType;
  
  public $policyEnforcementMeans;
  
  public $policyLabel;
  
  public $policyTopic;
  protected $policyTopicConstraintsType = AdPolicyTopicConstraint::class;
  protected $policyTopicConstraintsDataType = 'array';
  
  public $policyTopicDescription;
  protected $policyTopicEvidencesType = AdPolicyTopicEvidence::class;
  protected $policyTopicEvidencesDataType = 'array';
  
  public $policyTopicType;

  
  public function setAppealInfo(AdPolicyTopicAppealInfo $appealInfo)
  {
    $this->appealInfo = $appealInfo;
  }
  
  public function getAppealInfo()
  {
    return $this->appealInfo;
  }
  
  public function setHelpCenterLink($helpCenterLink)
  {
    $this->helpCenterLink = $helpCenterLink;
  }
  
  public function getHelpCenterLink()
  {
    return $this->helpCenterLink;
  }
  
  public function setPolicyDecisionType($policyDecisionType)
  {
    $this->policyDecisionType = $policyDecisionType;
  }
  
  public function getPolicyDecisionType()
  {
    return $this->policyDecisionType;
  }
  
  public function setPolicyEnforcementMeans($policyEnforcementMeans)
  {
    $this->policyEnforcementMeans = $policyEnforcementMeans;
  }
  
  public function getPolicyEnforcementMeans()
  {
    return $this->policyEnforcementMeans;
  }
  
  public function setPolicyLabel($policyLabel)
  {
    $this->policyLabel = $policyLabel;
  }
  
  public function getPolicyLabel()
  {
    return $this->policyLabel;
  }
  
  public function setPolicyTopic($policyTopic)
  {
    $this->policyTopic = $policyTopic;
  }
  
  public function getPolicyTopic()
  {
    return $this->policyTopic;
  }
  
  public function setPolicyTopicConstraints($policyTopicConstraints)
  {
    $this->policyTopicConstraints = $policyTopicConstraints;
  }
  
  public function getPolicyTopicConstraints()
  {
    return $this->policyTopicConstraints;
  }
  
  public function setPolicyTopicDescription($policyTopicDescription)
  {
    $this->policyTopicDescription = $policyTopicDescription;
  }
  
  public function getPolicyTopicDescription()
  {
    return $this->policyTopicDescription;
  }
  
  public function setPolicyTopicEvidences($policyTopicEvidences)
  {
    $this->policyTopicEvidences = $policyTopicEvidences;
  }
  
  public function getPolicyTopicEvidences()
  {
    return $this->policyTopicEvidences;
  }
  
  public function setPolicyTopicType($policyTopicType)
  {
    $this->policyTopicType = $policyTopicType;
  }
  
  public function getPolicyTopicType()
  {
    return $this->policyTopicType;
  }
}


class_alias(AdPolicyTopicEntry::class, 'Google_Service_DisplayVideo_AdPolicyTopicEntry');
