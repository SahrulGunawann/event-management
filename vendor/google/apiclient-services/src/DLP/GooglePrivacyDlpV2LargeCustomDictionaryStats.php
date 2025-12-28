<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2LargeCustomDictionaryStats extends \Google\Model
{
  
  public $approxNumPhrases;

  
  public function setApproxNumPhrases($approxNumPhrases)
  {
    $this->approxNumPhrases = $approxNumPhrases;
  }
  
  public function getApproxNumPhrases()
  {
    return $this->approxNumPhrases;
  }
}


class_alias(GooglePrivacyDlpV2LargeCustomDictionaryStats::class, 'Google_Service_DLP_GooglePrivacyDlpV2LargeCustomDictionaryStats');
