<?php


namespace Google\Service\HangoutsChat;

class Space extends \Google\Model
{
  
  public const PREDEFINED_PERMISSION_SETTINGS_PREDEFINED_PERMISSION_SETTINGS_UNSPECIFIED = 'PREDEFINED_PERMISSION_SETTINGS_UNSPECIFIED';
  
  public const PREDEFINED_PERMISSION_SETTINGS_COLLABORATION_SPACE = 'COLLABORATION_SPACE';
  
  public const PREDEFINED_PERMISSION_SETTINGS_ANNOUNCEMENT_SPACE = 'ANNOUNCEMENT_SPACE';
  
  public const SPACE_HISTORY_STATE_HISTORY_STATE_UNSPECIFIED = 'HISTORY_STATE_UNSPECIFIED';
  
  public const SPACE_HISTORY_STATE_HISTORY_OFF = 'HISTORY_OFF';
  
  public const SPACE_HISTORY_STATE_HISTORY_ON = 'HISTORY_ON';
  
  public const SPACE_THREADING_STATE_SPACE_THREADING_STATE_UNSPECIFIED = 'SPACE_THREADING_STATE_UNSPECIFIED';
  
  public const SPACE_THREADING_STATE_THREADED_MESSAGES = 'THREADED_MESSAGES';
  
  public const SPACE_THREADING_STATE_GROUPED_MESSAGES = 'GROUPED_MESSAGES';
  
  public const SPACE_THREADING_STATE_UNTHREADED_MESSAGES = 'UNTHREADED_MESSAGES';
  
  public const SPACE_TYPE_SPACE_TYPE_UNSPECIFIED = 'SPACE_TYPE_UNSPECIFIED';
  
  public const SPACE_TYPE_SPACE = 'SPACE';
  
  public const SPACE_TYPE_GROUP_CHAT = 'GROUP_CHAT';
  
  public const SPACE_TYPE_DIRECT_MESSAGE = 'DIRECT_MESSAGE';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_ROOM = 'ROOM';
  
  public const TYPE_DM = 'DM';
  protected $accessSettingsType = AccessSettings::class;
  protected $accessSettingsDataType = '';
  
  public $adminInstalled;
  
  public $createTime;
  
  public $customer;
  
  public $displayName;
  
  public $externalUserAllowed;
  
  public $importMode;
  
  public $importModeExpireTime;
  
  public $lastActiveTime;
  protected $membershipCountType = MembershipCount::class;
  protected $membershipCountDataType = '';
  
  public $name;
  protected $permissionSettingsType = PermissionSettings::class;
  protected $permissionSettingsDataType = '';
  
  public $predefinedPermissionSettings;
  
  public $singleUserBotDm;
  protected $spaceDetailsType = SpaceDetails::class;
  protected $spaceDetailsDataType = '';
  
  public $spaceHistoryState;
  
  public $spaceThreadingState;
  
  public $spaceType;
  
  public $spaceUri;
  
  public $threaded;
  
  public $type;

  
  public function setAccessSettings(AccessSettings $accessSettings)
  {
    $this->accessSettings = $accessSettings;
  }
  
  public function getAccessSettings()
  {
    return $this->accessSettings;
  }
  
  public function setAdminInstalled($adminInstalled)
  {
    $this->adminInstalled = $adminInstalled;
  }
  
  public function getAdminInstalled()
  {
    return $this->adminInstalled;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomer($customer)
  {
    $this->customer = $customer;
  }
  
  public function getCustomer()
  {
    return $this->customer;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExternalUserAllowed($externalUserAllowed)
  {
    $this->externalUserAllowed = $externalUserAllowed;
  }
  
  public function getExternalUserAllowed()
  {
    return $this->externalUserAllowed;
  }
  
  public function setImportMode($importMode)
  {
    $this->importMode = $importMode;
  }
  
  public function getImportMode()
  {
    return $this->importMode;
  }
  
  public function setImportModeExpireTime($importModeExpireTime)
  {
    $this->importModeExpireTime = $importModeExpireTime;
  }
  
  public function getImportModeExpireTime()
  {
    return $this->importModeExpireTime;
  }
  
  public function setLastActiveTime($lastActiveTime)
  {
    $this->lastActiveTime = $lastActiveTime;
  }
  
  public function getLastActiveTime()
  {
    return $this->lastActiveTime;
  }
  
  public function setMembershipCount(MembershipCount $membershipCount)
  {
    $this->membershipCount = $membershipCount;
  }
  
  public function getMembershipCount()
  {
    return $this->membershipCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPermissionSettings(PermissionSettings $permissionSettings)
  {
    $this->permissionSettings = $permissionSettings;
  }
  
  public function getPermissionSettings()
  {
    return $this->permissionSettings;
  }
  
  public function setPredefinedPermissionSettings($predefinedPermissionSettings)
  {
    $this->predefinedPermissionSettings = $predefinedPermissionSettings;
  }
  
  public function getPredefinedPermissionSettings()
  {
    return $this->predefinedPermissionSettings;
  }
  
  public function setSingleUserBotDm($singleUserBotDm)
  {
    $this->singleUserBotDm = $singleUserBotDm;
  }
  
  public function getSingleUserBotDm()
  {
    return $this->singleUserBotDm;
  }
  
  public function setSpaceDetails(SpaceDetails $spaceDetails)
  {
    $this->spaceDetails = $spaceDetails;
  }
  
  public function getSpaceDetails()
  {
    return $this->spaceDetails;
  }
  
  public function setSpaceHistoryState($spaceHistoryState)
  {
    $this->spaceHistoryState = $spaceHistoryState;
  }
  
  public function getSpaceHistoryState()
  {
    return $this->spaceHistoryState;
  }
  
  public function setSpaceThreadingState($spaceThreadingState)
  {
    $this->spaceThreadingState = $spaceThreadingState;
  }
  
  public function getSpaceThreadingState()
  {
    return $this->spaceThreadingState;
  }
  
  public function setSpaceType($spaceType)
  {
    $this->spaceType = $spaceType;
  }
  
  public function getSpaceType()
  {
    return $this->spaceType;
  }
  
  public function setSpaceUri($spaceUri)
  {
    $this->spaceUri = $spaceUri;
  }
  
  public function getSpaceUri()
  {
    return $this->spaceUri;
  }
  
  public function setThreaded($threaded)
  {
    $this->threaded = $threaded;
  }
  
  public function getThreaded()
  {
    return $this->threaded;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Space::class, 'Google_Service_HangoutsChat_Space');
