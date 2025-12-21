<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2QuoteInfo extends \Google\Model
{
  protected $dateTimeType = GooglePrivacyDlpV2DateTime::class;
  protected $dateTimeDataType = '';

  
  public function setDateTime(GooglePrivacyDlpV2DateTime $dateTime)
  {
    $this->dateTime = $dateTime;
  }
  
  public function getDateTime()
  {
    return $this->dateTime;
  }
}


class_alias(GooglePrivacyDlpV2QuoteInfo::class, 'Google_Service_DLP_GooglePrivacyDlpV2QuoteInfo');
