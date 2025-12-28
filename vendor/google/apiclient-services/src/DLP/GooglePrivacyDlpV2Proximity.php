<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Proximity extends \Google\Model
{
  
  public $windowAfter;
  
  public $windowBefore;

  
  public function setWindowAfter($windowAfter)
  {
    $this->windowAfter = $windowAfter;
  }
  
  public function getWindowAfter()
  {
    return $this->windowAfter;
  }
  
  public function setWindowBefore($windowBefore)
  {
    $this->windowBefore = $windowBefore;
  }
  
  public function getWindowBefore()
  {
    return $this->windowBefore;
  }
}


class_alias(GooglePrivacyDlpV2Proximity::class, 'Google_Service_DLP_GooglePrivacyDlpV2Proximity');
