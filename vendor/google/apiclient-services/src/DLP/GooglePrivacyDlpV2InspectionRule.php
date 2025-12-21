<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InspectionRule extends \Google\Model
{
  protected $exclusionRuleType = GooglePrivacyDlpV2ExclusionRule::class;
  protected $exclusionRuleDataType = '';
  protected $hotwordRuleType = GooglePrivacyDlpV2HotwordRule::class;
  protected $hotwordRuleDataType = '';

  
  public function setExclusionRule(GooglePrivacyDlpV2ExclusionRule $exclusionRule)
  {
    $this->exclusionRule = $exclusionRule;
  }
  
  public function getExclusionRule()
  {
    return $this->exclusionRule;
  }
  
  public function setHotwordRule(GooglePrivacyDlpV2HotwordRule $hotwordRule)
  {
    $this->hotwordRule = $hotwordRule;
  }
  
  public function getHotwordRule()
  {
    return $this->hotwordRule;
  }
}


class_alias(GooglePrivacyDlpV2InspectionRule::class, 'Google_Service_DLP_GooglePrivacyDlpV2InspectionRule');
