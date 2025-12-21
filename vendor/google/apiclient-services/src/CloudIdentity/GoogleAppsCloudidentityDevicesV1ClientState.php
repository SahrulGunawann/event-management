<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1ClientState extends \Google\Collection
{
  
  public const COMPLIANCE_STATE_COMPLIANCE_STATE_UNSPECIFIED = 'COMPLIANCE_STATE_UNSPECIFIED';
  
  public const COMPLIANCE_STATE_COMPLIANT = 'COMPLIANT';
  
  public const COMPLIANCE_STATE_NON_COMPLIANT = 'NON_COMPLIANT';
  
  public const HEALTH_SCORE_HEALTH_SCORE_UNSPECIFIED = 'HEALTH_SCORE_UNSPECIFIED';
  
  public const HEALTH_SCORE_VERY_POOR = 'VERY_POOR';
  
  public const HEALTH_SCORE_POOR = 'POOR';
  
  public const HEALTH_SCORE_NEUTRAL = 'NEUTRAL';
  
  public const HEALTH_SCORE_GOOD = 'GOOD';
  
  public const HEALTH_SCORE_VERY_GOOD = 'VERY_GOOD';
  
  public const MANAGED_MANAGED_STATE_UNSPECIFIED = 'MANAGED_STATE_UNSPECIFIED';
  
  public const MANAGED_MANAGED = 'MANAGED';
  
  public const MANAGED_UNMANAGED = 'UNMANAGED';
  
  public const OWNER_TYPE_OWNER_TYPE_UNSPECIFIED = 'OWNER_TYPE_UNSPECIFIED';
  
  public const OWNER_TYPE_OWNER_TYPE_CUSTOMER = 'OWNER_TYPE_CUSTOMER';
  
  public const OWNER_TYPE_OWNER_TYPE_PARTNER = 'OWNER_TYPE_PARTNER';
  protected $collection_key = 'assetTags';
  
  public $assetTags;
  
  public $complianceState;
  
  public $createTime;
  
  public $customId;
  
  public $etag;
  
  public $healthScore;
  protected $keyValuePairsType = GoogleAppsCloudidentityDevicesV1CustomAttributeValue::class;
  protected $keyValuePairsDataType = 'map';
  
  public $lastUpdateTime;
  
  public $managed;
  
  public $name;
  
  public $ownerType;
  
  public $scoreReason;

  
  public function setAssetTags($assetTags)
  {
    $this->assetTags = $assetTags;
  }
  
  public function getAssetTags()
  {
    return $this->assetTags;
  }
  
  public function setComplianceState($complianceState)
  {
    $this->complianceState = $complianceState;
  }
  
  public function getComplianceState()
  {
    return $this->complianceState;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomId($customId)
  {
    $this->customId = $customId;
  }
  
  public function getCustomId()
  {
    return $this->customId;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setHealthScore($healthScore)
  {
    $this->healthScore = $healthScore;
  }
  
  public function getHealthScore()
  {
    return $this->healthScore;
  }
  
  public function setKeyValuePairs($keyValuePairs)
  {
    $this->keyValuePairs = $keyValuePairs;
  }
  
  public function getKeyValuePairs()
  {
    return $this->keyValuePairs;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setManaged($managed)
  {
    $this->managed = $managed;
  }
  
  public function getManaged()
  {
    return $this->managed;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOwnerType($ownerType)
  {
    $this->ownerType = $ownerType;
  }
  
  public function getOwnerType()
  {
    return $this->ownerType;
  }
  
  public function setScoreReason($scoreReason)
  {
    $this->scoreReason = $scoreReason;
  }
  
  public function getScoreReason()
  {
    return $this->scoreReason;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1ClientState::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1ClientState');
