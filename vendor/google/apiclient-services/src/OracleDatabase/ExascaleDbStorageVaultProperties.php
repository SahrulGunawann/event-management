<?php


namespace Google\Service\OracleDatabase;

class ExascaleDbStorageVaultProperties extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_TERMINATING = 'TERMINATING';
  
  public const STATE_TERMINATED = 'TERMINATED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'vmClusterIds';
  
  public $additionalFlashCachePercent;
  
  public $attachedShapeAttributes;
  
  public $availableShapeAttributes;
  
  public $description;
  protected $exascaleDbStorageDetailsType = ExascaleDbStorageDetails::class;
  protected $exascaleDbStorageDetailsDataType = '';
  
  public $ociUri;
  
  public $ocid;
  
  public $state;
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';
  
  public $vmClusterCount;
  
  public $vmClusterIds;

  
  public function setAdditionalFlashCachePercent($additionalFlashCachePercent)
  {
    $this->additionalFlashCachePercent = $additionalFlashCachePercent;
  }
  
  public function getAdditionalFlashCachePercent()
  {
    return $this->additionalFlashCachePercent;
  }
  
  public function setAttachedShapeAttributes($attachedShapeAttributes)
  {
    $this->attachedShapeAttributes = $attachedShapeAttributes;
  }
  
  public function getAttachedShapeAttributes()
  {
    return $this->attachedShapeAttributes;
  }
  
  public function setAvailableShapeAttributes($availableShapeAttributes)
  {
    $this->availableShapeAttributes = $availableShapeAttributes;
  }
  
  public function getAvailableShapeAttributes()
  {
    return $this->availableShapeAttributes;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExascaleDbStorageDetails(ExascaleDbStorageDetails $exascaleDbStorageDetails)
  {
    $this->exascaleDbStorageDetails = $exascaleDbStorageDetails;
  }
  
  public function getExascaleDbStorageDetails()
  {
    return $this->exascaleDbStorageDetails;
  }
  
  public function setOciUri($ociUri)
  {
    $this->ociUri = $ociUri;
  }
  
  public function getOciUri()
  {
    return $this->ociUri;
  }
  
  public function setOcid($ocid)
  {
    $this->ocid = $ocid;
  }
  
  public function getOcid()
  {
    return $this->ocid;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTimeZone(TimeZone $timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setVmClusterCount($vmClusterCount)
  {
    $this->vmClusterCount = $vmClusterCount;
  }
  
  public function getVmClusterCount()
  {
    return $this->vmClusterCount;
  }
  
  public function setVmClusterIds($vmClusterIds)
  {
    $this->vmClusterIds = $vmClusterIds;
  }
  
  public function getVmClusterIds()
  {
    return $this->vmClusterIds;
  }
}


class_alias(ExascaleDbStorageVaultProperties::class, 'Google_Service_OracleDatabase_ExascaleDbStorageVaultProperties');
