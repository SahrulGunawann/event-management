<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListFileStoreDataProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'fileStoreDataProfiles';
  protected $fileStoreDataProfilesType = GooglePrivacyDlpV2FileStoreDataProfile::class;
  protected $fileStoreDataProfilesDataType = 'array';
  
  public $nextPageToken;

  
  public function setFileStoreDataProfiles($fileStoreDataProfiles)
  {
    $this->fileStoreDataProfiles = $fileStoreDataProfiles;
  }
  
  public function getFileStoreDataProfiles()
  {
    return $this->fileStoreDataProfiles;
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


class_alias(GooglePrivacyDlpV2ListFileStoreDataProfilesResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListFileStoreDataProfilesResponse');
