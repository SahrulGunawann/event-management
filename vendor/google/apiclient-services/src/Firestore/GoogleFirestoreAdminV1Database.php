<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1Database extends \Google\Model
{
  
  public const APP_ENGINE_INTEGRATION_MODE_APP_ENGINE_INTEGRATION_MODE_UNSPECIFIED = 'APP_ENGINE_INTEGRATION_MODE_UNSPECIFIED';
  
  public const APP_ENGINE_INTEGRATION_MODE_ENABLED = 'ENABLED';
  
  public const APP_ENGINE_INTEGRATION_MODE_DISABLED = 'DISABLED';
  
  public const CONCURRENCY_MODE_CONCURRENCY_MODE_UNSPECIFIED = 'CONCURRENCY_MODE_UNSPECIFIED';
  
  public const CONCURRENCY_MODE_OPTIMISTIC = 'OPTIMISTIC';
  
  public const CONCURRENCY_MODE_PESSIMISTIC = 'PESSIMISTIC';
  
  public const CONCURRENCY_MODE_OPTIMISTIC_WITH_ENTITY_GROUPS = 'OPTIMISTIC_WITH_ENTITY_GROUPS';
  
  public const DATABASE_EDITION_DATABASE_EDITION_UNSPECIFIED = 'DATABASE_EDITION_UNSPECIFIED';
  
  public const DATABASE_EDITION_STANDARD = 'STANDARD';
  
  public const DATABASE_EDITION_ENTERPRISE = 'ENTERPRISE';
  
  public const DELETE_PROTECTION_STATE_DELETE_PROTECTION_STATE_UNSPECIFIED = 'DELETE_PROTECTION_STATE_UNSPECIFIED';
  
  public const DELETE_PROTECTION_STATE_DELETE_PROTECTION_DISABLED = 'DELETE_PROTECTION_DISABLED';
  
  public const DELETE_PROTECTION_STATE_DELETE_PROTECTION_ENABLED = 'DELETE_PROTECTION_ENABLED';
  
  public const FIRESTORE_DATA_ACCESS_MODE_DATA_ACCESS_MODE_UNSPECIFIED = 'DATA_ACCESS_MODE_UNSPECIFIED';
  
  public const FIRESTORE_DATA_ACCESS_MODE_DATA_ACCESS_MODE_ENABLED = 'DATA_ACCESS_MODE_ENABLED';
  
  public const FIRESTORE_DATA_ACCESS_MODE_DATA_ACCESS_MODE_DISABLED = 'DATA_ACCESS_MODE_DISABLED';
  
  public const MONGODB_COMPATIBLE_DATA_ACCESS_MODE_DATA_ACCESS_MODE_UNSPECIFIED = 'DATA_ACCESS_MODE_UNSPECIFIED';
  
  public const MONGODB_COMPATIBLE_DATA_ACCESS_MODE_DATA_ACCESS_MODE_ENABLED = 'DATA_ACCESS_MODE_ENABLED';
  
  public const MONGODB_COMPATIBLE_DATA_ACCESS_MODE_DATA_ACCESS_MODE_DISABLED = 'DATA_ACCESS_MODE_DISABLED';
  
  public const POINT_IN_TIME_RECOVERY_ENABLEMENT_POINT_IN_TIME_RECOVERY_ENABLEMENT_UNSPECIFIED = 'POINT_IN_TIME_RECOVERY_ENABLEMENT_UNSPECIFIED';
  
  public const POINT_IN_TIME_RECOVERY_ENABLEMENT_POINT_IN_TIME_RECOVERY_ENABLED = 'POINT_IN_TIME_RECOVERY_ENABLED';
  
  public const POINT_IN_TIME_RECOVERY_ENABLEMENT_POINT_IN_TIME_RECOVERY_DISABLED = 'POINT_IN_TIME_RECOVERY_DISABLED';
  
  public const REALTIME_UPDATES_MODE_REALTIME_UPDATES_MODE_UNSPECIFIED = 'REALTIME_UPDATES_MODE_UNSPECIFIED';
  
  public const REALTIME_UPDATES_MODE_REALTIME_UPDATES_MODE_ENABLED = 'REALTIME_UPDATES_MODE_ENABLED';
  
  public const REALTIME_UPDATES_MODE_REALTIME_UPDATES_MODE_DISABLED = 'REALTIME_UPDATES_MODE_DISABLED';
  
  public const TYPE_DATABASE_TYPE_UNSPECIFIED = 'DATABASE_TYPE_UNSPECIFIED';
  
  public const TYPE_FIRESTORE_NATIVE = 'FIRESTORE_NATIVE';
  
  public const TYPE_DATASTORE_MODE = 'DATASTORE_MODE';
  
  public $appEngineIntegrationMode;
  protected $cmekConfigType = GoogleFirestoreAdminV1CmekConfig::class;
  protected $cmekConfigDataType = '';
  
  public $concurrencyMode;
  
  public $createTime;
  
  public $databaseEdition;
  
  public $deleteProtectionState;
  
  public $deleteTime;
  
  public $earliestVersionTime;
  
  public $etag;
  
  public $firestoreDataAccessMode;
  
  public $freeTier;
  
  public $keyPrefix;
  
  public $locationId;
  
  public $mongodbCompatibleDataAccessMode;
  
  public $name;
  
  public $pointInTimeRecoveryEnablement;
  
  public $previousId;
  
  public $realtimeUpdatesMode;
  protected $sourceInfoType = GoogleFirestoreAdminV1SourceInfo::class;
  protected $sourceInfoDataType = '';
  
  public $tags;
  
  public $type;
  
  public $uid;
  
  public $updateTime;
  
  public $versionRetentionPeriod;

  
  public function setAppEngineIntegrationMode($appEngineIntegrationMode)
  {
    $this->appEngineIntegrationMode = $appEngineIntegrationMode;
  }
  
  public function getAppEngineIntegrationMode()
  {
    return $this->appEngineIntegrationMode;
  }
  
  public function setCmekConfig(GoogleFirestoreAdminV1CmekConfig $cmekConfig)
  {
    $this->cmekConfig = $cmekConfig;
  }
  
  public function getCmekConfig()
  {
    return $this->cmekConfig;
  }
  
  public function setConcurrencyMode($concurrencyMode)
  {
    $this->concurrencyMode = $concurrencyMode;
  }
  
  public function getConcurrencyMode()
  {
    return $this->concurrencyMode;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatabaseEdition($databaseEdition)
  {
    $this->databaseEdition = $databaseEdition;
  }
  
  public function getDatabaseEdition()
  {
    return $this->databaseEdition;
  }
  
  public function setDeleteProtectionState($deleteProtectionState)
  {
    $this->deleteProtectionState = $deleteProtectionState;
  }
  
  public function getDeleteProtectionState()
  {
    return $this->deleteProtectionState;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setEarliestVersionTime($earliestVersionTime)
  {
    $this->earliestVersionTime = $earliestVersionTime;
  }
  
  public function getEarliestVersionTime()
  {
    return $this->earliestVersionTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFirestoreDataAccessMode($firestoreDataAccessMode)
  {
    $this->firestoreDataAccessMode = $firestoreDataAccessMode;
  }
  
  public function getFirestoreDataAccessMode()
  {
    return $this->firestoreDataAccessMode;
  }
  
  public function setFreeTier($freeTier)
  {
    $this->freeTier = $freeTier;
  }
  
  public function getFreeTier()
  {
    return $this->freeTier;
  }
  
  public function setKeyPrefix($keyPrefix)
  {
    $this->keyPrefix = $keyPrefix;
  }
  
  public function getKeyPrefix()
  {
    return $this->keyPrefix;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setMongodbCompatibleDataAccessMode($mongodbCompatibleDataAccessMode)
  {
    $this->mongodbCompatibleDataAccessMode = $mongodbCompatibleDataAccessMode;
  }
  
  public function getMongodbCompatibleDataAccessMode()
  {
    return $this->mongodbCompatibleDataAccessMode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPointInTimeRecoveryEnablement($pointInTimeRecoveryEnablement)
  {
    $this->pointInTimeRecoveryEnablement = $pointInTimeRecoveryEnablement;
  }
  
  public function getPointInTimeRecoveryEnablement()
  {
    return $this->pointInTimeRecoveryEnablement;
  }
  
  public function setPreviousId($previousId)
  {
    $this->previousId = $previousId;
  }
  
  public function getPreviousId()
  {
    return $this->previousId;
  }
  
  public function setRealtimeUpdatesMode($realtimeUpdatesMode)
  {
    $this->realtimeUpdatesMode = $realtimeUpdatesMode;
  }
  
  public function getRealtimeUpdatesMode()
  {
    return $this->realtimeUpdatesMode;
  }
  
  public function setSourceInfo(GoogleFirestoreAdminV1SourceInfo $sourceInfo)
  {
    $this->sourceInfo = $sourceInfo;
  }
  
  public function getSourceInfo()
  {
    return $this->sourceInfo;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersionRetentionPeriod($versionRetentionPeriod)
  {
    $this->versionRetentionPeriod = $versionRetentionPeriod;
  }
  
  public function getVersionRetentionPeriod()
  {
    return $this->versionRetentionPeriod;
  }
}


class_alias(GoogleFirestoreAdminV1Database::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1Database');
