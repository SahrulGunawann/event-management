<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DetectionRule extends \Google\Model
{
  protected $hotwordRuleType = GooglePrivacyDlpV2HotwordRule::class;
  protected $hotwordRuleDataType = '';

  
  public function setHotwordRule(GooglePrivacyDlpV2HotwordRule $hotwordRule)
  {
    $this->hotwordRule = $hotwordRule;
  }
  
  public function getHotwordRule()
  {
    return $this->hotwordRule;
  }
}


class_alias(GooglePrivacyDlpV2DetectionRule::class, 'Google_Service_DLP_GooglePrivacyDlpV2DetectionRule');
