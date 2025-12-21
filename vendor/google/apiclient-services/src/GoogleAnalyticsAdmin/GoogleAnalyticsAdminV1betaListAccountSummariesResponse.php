<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaListAccountSummariesResponse extends \Google\Collection
{
  protected $collection_key = 'accountSummaries';
  protected $accountSummariesType = GoogleAnalyticsAdminV1betaAccountSummary::class;
  protected $accountSummariesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAccountSummaries($accountSummaries)
  {
    $this->accountSummaries = $accountSummaries;
  }
  
  public function getAccountSummaries()
  {
    return $this->accountSummaries;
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


class_alias(GoogleAnalyticsAdminV1betaListAccountSummariesResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaListAccountSummariesResponse');
