<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Schedule extends \Google\Model
{
  
  public $recurrencePeriodDuration;

  
  public function setRecurrencePeriodDuration($recurrencePeriodDuration)
  {
    $this->recurrencePeriodDuration = $recurrencePeriodDuration;
  }
  
  public function getRecurrencePeriodDuration()
  {
    return $this->recurrencePeriodDuration;
  }
}


class_alias(GooglePrivacyDlpV2Schedule::class, 'Google_Service_DLP_GooglePrivacyDlpV2Schedule');
