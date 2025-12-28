<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryFileStoreConditions extends \Google\Model
{
  protected $cloudStorageConditionsType = GooglePrivacyDlpV2DiscoveryCloudStorageConditions::class;
  protected $cloudStorageConditionsDataType = '';
  
  public $createdAfter;
  
  public $minAge;

  
  public function setCloudStorageConditions(GooglePrivacyDlpV2DiscoveryCloudStorageConditions $cloudStorageConditions)
  {
    $this->cloudStorageConditions = $cloudStorageConditions;
  }
  
  public function getCloudStorageConditions()
  {
    return $this->cloudStorageConditions;
  }
  
  public function setCreatedAfter($createdAfter)
  {
    $this->createdAfter = $createdAfter;
  }
  
  public function getCreatedAfter()
  {
    return $this->createdAfter;
  }
  
  public function setMinAge($minAge)
  {
    $this->minAge = $minAge;
  }
  
  public function getMinAge()
  {
    return $this->minAge;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryFileStoreConditions::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryFileStoreConditions');
