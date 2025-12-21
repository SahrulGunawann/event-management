<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TagValue extends \Google\Model
{
  
  public $namespacedValue;

  
  public function setNamespacedValue($namespacedValue)
  {
    $this->namespacedValue = $namespacedValue;
  }
  
  public function getNamespacedValue()
  {
    return $this->namespacedValue;
  }
}


class_alias(GooglePrivacyDlpV2TagValue::class, 'Google_Service_DLP_GooglePrivacyDlpV2TagValue');
