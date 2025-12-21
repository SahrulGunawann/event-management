<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2PublishToDataplexCatalog extends \Google\Model
{
  
  public $lowerDataRiskToLow;

  
  public function setLowerDataRiskToLow($lowerDataRiskToLow)
  {
    $this->lowerDataRiskToLow = $lowerDataRiskToLow;
  }
  
  public function getLowerDataRiskToLow()
  {
    return $this->lowerDataRiskToLow;
  }
}


class_alias(GooglePrivacyDlpV2PublishToDataplexCatalog::class, 'Google_Service_DLP_GooglePrivacyDlpV2PublishToDataplexCatalog');
