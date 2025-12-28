<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ServicesSearchSearchAds360Request extends \Google\Model
{
  
  public const SUMMARY_ROW_SETTING_UNSPECIFIED = 'UNSPECIFIED';
  
  public const SUMMARY_ROW_SETTING_UNKNOWN = 'UNKNOWN';
  
  public const SUMMARY_ROW_SETTING_NO_SUMMARY_ROW = 'NO_SUMMARY_ROW';
  
  public const SUMMARY_ROW_SETTING_SUMMARY_ROW_WITH_RESULTS = 'SUMMARY_ROW_WITH_RESULTS';
  
  public const SUMMARY_ROW_SETTING_SUMMARY_ROW_ONLY = 'SUMMARY_ROW_ONLY';
  
  public $pageSize;
  
  public $pageToken;
  
  public $query;
  
  public $returnTotalResultsCount;
  
  public $summaryRowSetting;
  
  public $validateOnly;

  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setReturnTotalResultsCount($returnTotalResultsCount)
  {
    $this->returnTotalResultsCount = $returnTotalResultsCount;
  }
  
  public function getReturnTotalResultsCount()
  {
    return $this->returnTotalResultsCount;
  }
  
  public function setSummaryRowSetting($summaryRowSetting)
  {
    $this->summaryRowSetting = $summaryRowSetting;
  }
  
  public function getSummaryRowSetting()
  {
    return $this->summaryRowSetting;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(GoogleAdsSearchads360V0ServicesSearchSearchAds360Request::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ServicesSearchSearchAds360Request');
