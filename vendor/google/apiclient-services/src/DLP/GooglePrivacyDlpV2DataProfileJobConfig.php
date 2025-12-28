<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataProfileJobConfig extends \Google\Collection
{
  protected $collection_key = 'inspectTemplates';
  protected $dataProfileActionsType = GooglePrivacyDlpV2DataProfileAction::class;
  protected $dataProfileActionsDataType = 'array';
  
  public $inspectTemplates;
  protected $locationType = GooglePrivacyDlpV2DataProfileLocation::class;
  protected $locationDataType = '';
  protected $otherCloudStartingLocationType = GooglePrivacyDlpV2OtherCloudDiscoveryStartingLocation::class;
  protected $otherCloudStartingLocationDataType = '';
  
  public $projectId;

  
  public function setDataProfileActions($dataProfileActions)
  {
    $this->dataProfileActions = $dataProfileActions;
  }
  
  public function getDataProfileActions()
  {
    return $this->dataProfileActions;
  }
  
  public function setInspectTemplates($inspectTemplates)
  {
    $this->inspectTemplates = $inspectTemplates;
  }
  
  public function getInspectTemplates()
  {
    return $this->inspectTemplates;
  }
  
  public function setLocation(GooglePrivacyDlpV2DataProfileLocation $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setOtherCloudStartingLocation(GooglePrivacyDlpV2OtherCloudDiscoveryStartingLocation $otherCloudStartingLocation)
  {
    $this->otherCloudStartingLocation = $otherCloudStartingLocation;
  }
  
  public function getOtherCloudStartingLocation()
  {
    return $this->otherCloudStartingLocation;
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


class_alias(GooglePrivacyDlpV2DataProfileJobConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataProfileJobConfig');
