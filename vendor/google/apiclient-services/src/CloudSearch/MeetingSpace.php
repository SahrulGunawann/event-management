<?php


namespace Google\Service\CloudSearch;

class MeetingSpace extends \Google\Collection
{
  protected $collection_key = 'phoneAccess';
  
  public $acceptedNumberClass;
  protected $broadcastAccessType = BroadcastAccess::class;
  protected $broadcastAccessDataType = '';
  protected $callInfoType = CallInfo::class;
  protected $callInfoDataType = '';
  protected $gatewayAccessType = GatewayAccess::class;
  protected $gatewayAccessDataType = '';
  protected $gatewaySipAccessType = GatewaySipAccess::class;
  protected $gatewaySipAccessDataType = 'array';
  
  public $meetingAlias;
  
  public $meetingCode;
  
  public $meetingSpaceId;
  
  public $meetingUrl;
  
  public $moreJoinUrl;
  protected $phoneAccessType = PhoneAccess::class;
  protected $phoneAccessDataType = 'array';
  protected $settingsType = Settings::class;
  protected $settingsDataType = '';
  protected $universalPhoneAccessType = UniversalPhoneAccess::class;
  protected $universalPhoneAccessDataType = '';

  
  public function setAcceptedNumberClass($acceptedNumberClass)
  {
    $this->acceptedNumberClass = $acceptedNumberClass;
  }
  
  public function getAcceptedNumberClass()
  {
    return $this->acceptedNumberClass;
  }
  
  public function setBroadcastAccess(BroadcastAccess $broadcastAccess)
  {
    $this->broadcastAccess = $broadcastAccess;
  }
  
  public function getBroadcastAccess()
  {
    return $this->broadcastAccess;
  }
  
  public function setCallInfo(CallInfo $callInfo)
  {
    $this->callInfo = $callInfo;
  }
  
  public function getCallInfo()
  {
    return $this->callInfo;
  }
  
  public function setGatewayAccess(GatewayAccess $gatewayAccess)
  {
    $this->gatewayAccess = $gatewayAccess;
  }
  
  public function getGatewayAccess()
  {
    return $this->gatewayAccess;
  }
  
  public function setGatewaySipAccess($gatewaySipAccess)
  {
    $this->gatewaySipAccess = $gatewaySipAccess;
  }
  
  public function getGatewaySipAccess()
  {
    return $this->gatewaySipAccess;
  }
  
  public function setMeetingAlias($meetingAlias)
  {
    $this->meetingAlias = $meetingAlias;
  }
  
  public function getMeetingAlias()
  {
    return $this->meetingAlias;
  }
  
  public function setMeetingCode($meetingCode)
  {
    $this->meetingCode = $meetingCode;
  }
  
  public function getMeetingCode()
  {
    return $this->meetingCode;
  }
  
  public function setMeetingSpaceId($meetingSpaceId)
  {
    $this->meetingSpaceId = $meetingSpaceId;
  }
  
  public function getMeetingSpaceId()
  {
    return $this->meetingSpaceId;
  }
  
  public function setMeetingUrl($meetingUrl)
  {
    $this->meetingUrl = $meetingUrl;
  }
  
  public function getMeetingUrl()
  {
    return $this->meetingUrl;
  }
  
  public function setMoreJoinUrl($moreJoinUrl)
  {
    $this->moreJoinUrl = $moreJoinUrl;
  }
  
  public function getMoreJoinUrl()
  {
    return $this->moreJoinUrl;
  }
  
  public function setPhoneAccess($phoneAccess)
  {
    $this->phoneAccess = $phoneAccess;
  }
  
  public function getPhoneAccess()
  {
    return $this->phoneAccess;
  }
  
  public function setSettings(Settings $settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
  
  public function setUniversalPhoneAccess(UniversalPhoneAccess $universalPhoneAccess)
  {
    $this->universalPhoneAccess = $universalPhoneAccess;
  }
  
  public function getUniversalPhoneAccess()
  {
    return $this->universalPhoneAccess;
  }
}


class_alias(MeetingSpace::class, 'Google_Service_CloudSearch_MeetingSpace');
