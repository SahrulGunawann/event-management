<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ServicesSearchSearchAds360StreamRequest extends \Google\Model
{
  
  public $batchSize;
  
  public $query;
  
  public $summaryRowSetting;

  
  public function setBatchSize($batchSize)
  {
    $this->batchSize = $batchSize;
  }
  
  public function getBatchSize()
  {
    return $this->batchSize;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setSummaryRowSetting($summaryRowSetting)
  {
    $this->summaryRowSetting = $summaryRowSetting;
  }
  
  public function getSummaryRowSetting()
  {
    return $this->summaryRowSetting;
  }
}


class_alias(GoogleAdsSearchads360V0ServicesSearchSearchAds360StreamRequest::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ServicesSearchSearchAds360StreamRequest');
