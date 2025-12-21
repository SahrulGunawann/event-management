<?php


namespace Google\Service\CloudProfiler;

class ListProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'profiles';
  
  public $nextPageToken;
  protected $profilesType = Profile::class;
  protected $profilesDataType = 'array';
  
  public $skippedProfiles;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProfiles($profiles)
  {
    $this->profiles = $profiles;
  }
  
  public function getProfiles()
  {
    return $this->profiles;
  }
  
  public function setSkippedProfiles($skippedProfiles)
  {
    $this->skippedProfiles = $skippedProfiles;
  }
  
  public function getSkippedProfiles()
  {
    return $this->skippedProfiles;
  }
}


class_alias(ListProfilesResponse::class, 'Google_Service_CloudProfiler_ListProfilesResponse');
