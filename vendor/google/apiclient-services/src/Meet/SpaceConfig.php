<?php


namespace Google\Service\Meet;

class SpaceConfig extends \Google\Model
{
  
  public const ACCESS_TYPE_ACCESS_TYPE_UNSPECIFIED = 'ACCESS_TYPE_UNSPECIFIED';
  
  public const ACCESS_TYPE_OPEN = 'OPEN';
  
  public const ACCESS_TYPE_TRUSTED = 'TRUSTED';
  
  public const ACCESS_TYPE_RESTRICTED = 'RESTRICTED';
  
  public const ATTENDANCE_REPORT_GENERATION_TYPE_ATTENDANCE_REPORT_GENERATION_TYPE_UNSPECIFIED = 'ATTENDANCE_REPORT_GENERATION_TYPE_UNSPECIFIED';
  
  public const ATTENDANCE_REPORT_GENERATION_TYPE_GENERATE_REPORT = 'GENERATE_REPORT';
  
  public const ATTENDANCE_REPORT_GENERATION_TYPE_DO_NOT_GENERATE = 'DO_NOT_GENERATE';
  
  public const ENTRY_POINT_ACCESS_ENTRY_POINT_ACCESS_UNSPECIFIED = 'ENTRY_POINT_ACCESS_UNSPECIFIED';
  
  public const ENTRY_POINT_ACCESS_ALL = 'ALL';
  
  public const ENTRY_POINT_ACCESS_CREATOR_APP_ONLY = 'CREATOR_APP_ONLY';
  
  public const MODERATION_MODERATION_UNSPECIFIED = 'MODERATION_UNSPECIFIED';
  
  public const MODERATION_OFF = 'OFF';
  
  public const MODERATION_ON = 'ON';
  
  public $accessType;
  protected $artifactConfigType = ArtifactConfig::class;
  protected $artifactConfigDataType = '';
  
  public $attendanceReportGenerationType;
  
  public $entryPointAccess;
  
  public $moderation;
  protected $moderationRestrictionsType = ModerationRestrictions::class;
  protected $moderationRestrictionsDataType = '';

  
  public function setAccessType($accessType)
  {
    $this->accessType = $accessType;
  }
  
  public function getAccessType()
  {
    return $this->accessType;
  }
  
  public function setArtifactConfig(ArtifactConfig $artifactConfig)
  {
    $this->artifactConfig = $artifactConfig;
  }
  
  public function getArtifactConfig()
  {
    return $this->artifactConfig;
  }
  
  public function setAttendanceReportGenerationType($attendanceReportGenerationType)
  {
    $this->attendanceReportGenerationType = $attendanceReportGenerationType;
  }
  
  public function getAttendanceReportGenerationType()
  {
    return $this->attendanceReportGenerationType;
  }
  
  public function setEntryPointAccess($entryPointAccess)
  {
    $this->entryPointAccess = $entryPointAccess;
  }
  
  public function getEntryPointAccess()
  {
    return $this->entryPointAccess;
  }
  
  public function setModeration($moderation)
  {
    $this->moderation = $moderation;
  }
  
  public function getModeration()
  {
    return $this->moderation;
  }
  
  public function setModerationRestrictions(ModerationRestrictions $moderationRestrictions)
  {
    $this->moderationRestrictions = $moderationRestrictions;
  }
  
  public function getModerationRestrictions()
  {
    return $this->moderationRestrictions;
  }
}


class_alias(SpaceConfig::class, 'Google_Service_Meet_SpaceConfig');
