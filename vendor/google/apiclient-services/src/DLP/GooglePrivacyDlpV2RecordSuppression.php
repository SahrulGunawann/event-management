<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RecordSuppression extends \Google\Model
{
  protected $conditionType = GooglePrivacyDlpV2RecordCondition::class;
  protected $conditionDataType = '';

  
  public function setCondition(GooglePrivacyDlpV2RecordCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
}


class_alias(GooglePrivacyDlpV2RecordSuppression::class, 'Google_Service_DLP_GooglePrivacyDlpV2RecordSuppression');
