<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TagFilter extends \Google\Model
{
  
  public $namespacedTagKey;
  
  public $namespacedTagValue;

  
  public function setNamespacedTagKey($namespacedTagKey)
  {
    $this->namespacedTagKey = $namespacedTagKey;
  }
  
  public function getNamespacedTagKey()
  {
    return $this->namespacedTagKey;
  }
  
  public function setNamespacedTagValue($namespacedTagValue)
  {
    $this->namespacedTagValue = $namespacedTagValue;
  }
  
  public function getNamespacedTagValue()
  {
    return $this->namespacedTagValue;
  }
}


class_alias(GooglePrivacyDlpV2TagFilter::class, 'Google_Service_DLP_GooglePrivacyDlpV2TagFilter');
