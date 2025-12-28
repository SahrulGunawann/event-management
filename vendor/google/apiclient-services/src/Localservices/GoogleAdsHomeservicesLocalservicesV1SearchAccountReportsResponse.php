<?php


namespace Google\Service\Localservices;

class GoogleAdsHomeservicesLocalservicesV1SearchAccountReportsResponse extends \Google\Collection
{
  protected $collection_key = 'accountReports';
  protected $accountReportsType = GoogleAdsHomeservicesLocalservicesV1AccountReport::class;
  protected $accountReportsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAccountReports($accountReports)
  {
    $this->accountReports = $accountReports;
  }
  
  public function getAccountReports()
  {
    return $this->accountReports;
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


class_alias(GoogleAdsHomeservicesLocalservicesV1SearchAccountReportsResponse::class, 'Google_Service_Localservices_GoogleAdsHomeservicesLocalservicesV1SearchAccountReportsResponse');
