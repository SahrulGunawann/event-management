<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ReplaceValueConfig extends \Google\Model
{
  protected $newValueType = GooglePrivacyDlpV2Value::class;
  protected $newValueDataType = '';

  
  public function setNewValue(GooglePrivacyDlpV2Value $newValue)
  {
    $this->newValue = $newValue;
  }
  
  public function getNewValue()
  {
    return $this->newValue;
  }
}


class_alias(GooglePrivacyDlpV2ReplaceValueConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2ReplaceValueConfig');
