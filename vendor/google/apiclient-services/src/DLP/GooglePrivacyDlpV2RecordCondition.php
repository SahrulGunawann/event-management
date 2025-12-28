<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RecordCondition extends \Google\Model
{
  protected $expressionsType = GooglePrivacyDlpV2Expressions::class;
  protected $expressionsDataType = '';

  
  public function setExpressions(GooglePrivacyDlpV2Expressions $expressions)
  {
    $this->expressions = $expressions;
  }
  
  public function getExpressions()
  {
    return $this->expressions;
  }
}


class_alias(GooglePrivacyDlpV2RecordCondition::class, 'Google_Service_DLP_GooglePrivacyDlpV2RecordCondition');
