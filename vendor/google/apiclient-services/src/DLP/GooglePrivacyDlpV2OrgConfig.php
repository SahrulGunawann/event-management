<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2OrgConfig extends \Google\Model
{
  protected $locationType = GooglePrivacyDlpV2DiscoveryStartingLocation::class;
  protected $locationDataType = '';
  
  public $projectId;

  
  public function setLocation(GooglePrivacyDlpV2DiscoveryStartingLocation $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(GooglePrivacyDlpV2OrgConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2OrgConfig');
