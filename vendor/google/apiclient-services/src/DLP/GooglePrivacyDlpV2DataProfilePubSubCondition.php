<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataProfilePubSubCondition extends \Google\Model
{
  protected $expressionsType = GooglePrivacyDlpV2PubSubExpressions::class;
  protected $expressionsDataType = '';

  
  public function setExpressions(GooglePrivacyDlpV2PubSubExpressions $expressions)
  {
    $this->expressions = $expressions;
  }
  
  public function getExpressions()
  {
    return $this->expressions;
  }
}


class_alias(GooglePrivacyDlpV2DataProfilePubSubCondition::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataProfilePubSubCondition');
