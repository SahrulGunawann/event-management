<?php


namespace Google\Service\Networkconnectivity;

class QuotaProperties extends \Google\Model
{
  public $quotaMode;

  public function setQuotaMode($quotaMode)
  {
    $this->quotaMode = $quotaMode;
  }
  public function getQuotaMode()
  {
    return $this->quotaMode;
  }
}


class_alias(QuotaProperties::class, 'Google_Service_Networkconnectivity_QuotaProperties');
