<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListColumnDataProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'columnDataProfiles';
  protected $columnDataProfilesType = GooglePrivacyDlpV2ColumnDataProfile::class;
  protected $columnDataProfilesDataType = 'array';
  
  public $nextPageToken;

  
  public function setColumnDataProfiles($columnDataProfiles)
  {
    $this->columnDataProfiles = $columnDataProfiles;
  }
  
  public function getColumnDataProfiles()
  {
    return $this->columnDataProfiles;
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


class_alias(GooglePrivacyDlpV2ListColumnDataProfilesResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListColumnDataProfilesResponse');
