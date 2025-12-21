<?php


namespace Google\Service\Vault;

class ExportOptions extends \Google\Model
{
  
  public const REGION_EXPORT_REGION_UNSPECIFIED = 'EXPORT_REGION_UNSPECIFIED';
  
  public const REGION_ANY = 'ANY';
  
  public const REGION_US = 'US';
  
  public const REGION_EUROPE = 'EUROPE';
  protected $calendarOptionsType = CalendarExportOptions::class;
  protected $calendarOptionsDataType = '';
  protected $driveOptionsType = DriveExportOptions::class;
  protected $driveOptionsDataType = '';
  protected $geminiOptionsType = GeminiExportOptions::class;
  protected $geminiOptionsDataType = '';
  protected $groupsOptionsType = GroupsExportOptions::class;
  protected $groupsOptionsDataType = '';
  protected $hangoutsChatOptionsType = HangoutsChatExportOptions::class;
  protected $hangoutsChatOptionsDataType = '';
  protected $mailOptionsType = MailExportOptions::class;
  protected $mailOptionsDataType = '';
  
  public $region;
  protected $voiceOptionsType = VoiceExportOptions::class;
  protected $voiceOptionsDataType = '';

  
  public function setCalendarOptions(CalendarExportOptions $calendarOptions)
  {
    $this->calendarOptions = $calendarOptions;
  }
  
  public function getCalendarOptions()
  {
    return $this->calendarOptions;
  }
  
  public function setDriveOptions(DriveExportOptions $driveOptions)
  {
    $this->driveOptions = $driveOptions;
  }
  
  public function getDriveOptions()
  {
    return $this->driveOptions;
  }
  
  public function setGeminiOptions(GeminiExportOptions $geminiOptions)
  {
    $this->geminiOptions = $geminiOptions;
  }
  
  public function getGeminiOptions()
  {
    return $this->geminiOptions;
  }
  
  public function setGroupsOptions(GroupsExportOptions $groupsOptions)
  {
    $this->groupsOptions = $groupsOptions;
  }
  
  public function getGroupsOptions()
  {
    return $this->groupsOptions;
  }
  
  public function setHangoutsChatOptions(HangoutsChatExportOptions $hangoutsChatOptions)
  {
    $this->hangoutsChatOptions = $hangoutsChatOptions;
  }
  
  public function getHangoutsChatOptions()
  {
    return $this->hangoutsChatOptions;
  }
  
  public function setMailOptions(MailExportOptions $mailOptions)
  {
    $this->mailOptions = $mailOptions;
  }
  
  public function getMailOptions()
  {
    return $this->mailOptions;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setVoiceOptions(VoiceExportOptions $voiceOptions)
  {
    $this->voiceOptions = $voiceOptions;
  }
  
  public function getVoiceOptions()
  {
    return $this->voiceOptions;
  }
}


class_alias(ExportOptions::class, 'Google_Service_Vault_ExportOptions');
