<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataProfileFindingLocation extends \Google\Model
{
  
  public $containerName;
  protected $dataProfileFindingRecordLocationType = GooglePrivacyDlpV2DataProfileFindingRecordLocation::class;
  protected $dataProfileFindingRecordLocationDataType = '';

  
  public function setContainerName($containerName)
  {
    $this->containerName = $containerName;
  }
  
  public function getContainerName()
  {
    return $this->containerName;
  }
  
  public function setDataProfileFindingRecordLocation(GooglePrivacyDlpV2DataProfileFindingRecordLocation $dataProfileFindingRecordLocation)
  {
    $this->dataProfileFindingRecordLocation = $dataProfileFindingRecordLocation;
  }
  
  public function getDataProfileFindingRecordLocation()
  {
    return $this->dataProfileFindingRecordLocation;
  }
}


class_alias(GooglePrivacyDlpV2DataProfileFindingLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataProfileFindingLocation');
