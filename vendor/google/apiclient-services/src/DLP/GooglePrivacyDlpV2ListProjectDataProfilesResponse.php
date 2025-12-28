<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListProjectDataProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'projectDataProfiles';
  
  public $nextPageToken;
  protected $projectDataProfilesType = GooglePrivacyDlpV2ProjectDataProfile::class;
  protected $projectDataProfilesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProjectDataProfiles($projectDataProfiles)
  {
    $this->projectDataProfiles = $projectDataProfiles;
  }
  
  public function getProjectDataProfiles()
  {
    return $this->projectDataProfiles;
  }
}


class_alias(GooglePrivacyDlpV2ListProjectDataProfilesResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListProjectDataProfilesResponse');
