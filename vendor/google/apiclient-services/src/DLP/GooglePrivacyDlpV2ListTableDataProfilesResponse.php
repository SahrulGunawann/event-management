<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListTableDataProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'tableDataProfiles';
  
  public $nextPageToken;
  protected $tableDataProfilesType = GooglePrivacyDlpV2TableDataProfile::class;
  protected $tableDataProfilesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTableDataProfiles($tableDataProfiles)
  {
    $this->tableDataProfiles = $tableDataProfiles;
  }
  
  public function getTableDataProfiles()
  {
    return $this->tableDataProfiles;
  }
}


class_alias(GooglePrivacyDlpV2ListTableDataProfilesResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListTableDataProfilesResponse');
