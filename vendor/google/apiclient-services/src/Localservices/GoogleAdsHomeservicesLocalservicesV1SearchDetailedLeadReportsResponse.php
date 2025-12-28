<?php


namespace Google\Service\Localservices;

class GoogleAdsHomeservicesLocalservicesV1SearchDetailedLeadReportsResponse extends \Google\Collection
{
  protected $collection_key = 'detailedLeadReports';
  protected $detailedLeadReportsType = GoogleAdsHomeservicesLocalservicesV1DetailedLeadReport::class;
  protected $detailedLeadReportsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDetailedLeadReports($detailedLeadReports)
  {
    $this->detailedLeadReports = $detailedLeadReports;
  }
  
  public function getDetailedLeadReports()
  {
    return $this->detailedLeadReports;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleAdsHomeservicesLocalservicesV1SearchDetailedLeadReportsResponse::class, 'Google_Service_Localservices_GoogleAdsHomeservicesLocalservicesV1SearchDetailedLeadReportsResponse');
