<?php


namespace Google\Service\Adsense;

class ListSavedReportsResponse extends \Google\Collection
{
  protected $collection_key = 'savedReports';
  
  public $nextPageToken;
  protected $savedReportsType = SavedReport::class;
  protected $savedReportsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSavedReports($savedReports)
  {
    $this->savedReports = $savedReports;
  }
  
  public function getSavedReports()
  {
    return $this->savedReports;
  }
}


class_alias(ListSavedReportsResponse::class, 'Google_Service_Adsense_ListSavedReportsResponse');
