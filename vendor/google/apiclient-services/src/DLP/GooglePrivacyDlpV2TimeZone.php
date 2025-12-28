<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TimeZone extends \Google\Model
{
  
  public $offsetMinutes;

  
  public function setOffsetMinutes($offsetMinutes)
  {
    $this->offsetMinutes = $offsetMinutes;
  }
  
  public function getOffsetMinutes()
  {
    return $this->offsetMinutes;
  }
}


class_alias(GooglePrivacyDlpV2TimeZone::class, 'Google_Service_DLP_GooglePrivacyDlpV2TimeZone');
