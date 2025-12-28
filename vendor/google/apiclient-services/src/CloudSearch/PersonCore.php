<?php


namespace Google\Service\CloudSearch;

class PersonCore extends \Google\Collection
{
  public const AVAILABILITY_STATUS_UNKNOWN = 'UNKNOWN';
  public const AVAILABILITY_STATUS_OUT_OF_OFFICE = 'OUT_OF_OFFICE';
  public const AVAILABILITY_STATUS_OUTSIDE_WORKING_HOURS = 'OUTSIDE_WORKING_HOURS';
  public const AVAILABILITY_STATUS_AVAILABLE = 'AVAILABLE';
  protected $collection_key = 'phoneNumbers';
  
  public $addressMeAs;
  protected $adminToType = PersonCore::class;
  protected $adminToDataType = 'array';
  protected $adminsType = PersonCore::class;
  protected $adminsDataType = 'array';
  
  public $availabilityStatus;
  protected $birthdayType = Date::class;
  protected $birthdayDataType = '';
  protected $calendarUrlType = SafeUrlProto::class;
  protected $calendarUrlDataType = '';
  protected $chatUrlType = SafeUrlProto::class;
  protected $chatUrlDataType = '';
  
  public $costCenter;
  
  public $department;
  protected $directReportsType = PersonCore::class;
  protected $directReportsDataType = 'array';
  protected $dottedLineManagersType = PersonCore::class;
  protected $dottedLineManagersDataType = 'array';
  protected $dottedLineReportsType = PersonCore::class;
  protected $dottedLineReportsDataType = 'array';
  
  public $emails;
  
  public $employeeId;
  
  public $fingerprint;
  
  public $ftePermille;
  protected $geoLocationType = MapInfo::class;
  protected $geoLocationDataType = '';
  
  public $gmailUrl;
  
  public $jobTitle;
  
  public $keywordTypes;
  
  public $keywords;
  protected $linksType = EnterpriseTopazFrontendTeamsLink::class;
  protected $linksDataType = 'array';
  
  public $location;
  protected $managersType = PersonCore::class;
  protected $managersDataType = 'array';
  
  public $mission;
  
  public $name;
  
  public $officeLocation;
  
  public $personId;
  protected $phoneNumbersType = EnterpriseTopazFrontendTeamsPersonCorePhoneNumber::class;
  protected $phoneNumbersDataType = 'array';
  protected $photoUrlType = SafeUrlProto::class;
  protected $photoUrlDataType = '';
  
  public $postalAddress;
  
  public $totalDirectReportsCount;
  
  public $totalDlrCount;
  
  public $totalFteCount;
  
  public $username;
  
  public $waldoComeBackTime;

  
  public function setAddressMeAs($addressMeAs)
  {
    $this->addressMeAs = $addressMeAs;
  }
  
  public function getAddressMeAs()
  {
    return $this->addressMeAs;
  }
  
  public function setAdminTo($adminTo)
  {
    $this->adminTo = $adminTo;
  }
  
  public function getAdminTo()
  {
    return $this->adminTo;
  }
  
  public function setAdmins($admins)
  {
    $this->admins = $admins;
  }
  
  public function getAdmins()
  {
    return $this->admins;
  }
  
  public function setAvailabilityStatus($availabilityStatus)
  {
    $this->availabilityStatus = $availabilityStatus;
  }
  
  public function getAvailabilityStatus()
  {
    return $this->availabilityStatus;
  }
  
  public function setBirthday(Date $birthday)
  {
    $this->birthday = $birthday;
  }
  
  public function getBirthday()
  {
    return $this->birthday;
  }
  
  public function setCalendarUrl(SafeUrlProto $calendarUrl)
  {
    $this->calendarUrl = $calendarUrl;
  }
  
  public function getCalendarUrl()
  {
    return $this->calendarUrl;
  }
  
  public function setChatUrl(SafeUrlProto $chatUrl)
  {
    $this->chatUrl = $chatUrl;
  }
  
  public function getChatUrl()
  {
    return $this->chatUrl;
  }
  
  public function setCostCenter($costCenter)
  {
    $this->costCenter = $costCenter;
  }
  
  public function getCostCenter()
  {
    return $this->costCenter;
  }
  
  public function setDepartment($department)
  {
    $this->department = $department;
  }
  
  public function getDepartment()
  {
    return $this->department;
  }
  
  public function setDirectReports($directReports)
  {
    $this->directReports = $directReports;
  }
  
  public function getDirectReports()
  {
    return $this->directReports;
  }
  
  public function setDottedLineManagers($dottedLineManagers)
  {
    $this->dottedLineManagers = $dottedLineManagers;
  }
  
  public function getDottedLineManagers()
  {
    return $this->dottedLineManagers;
  }
  
  public function setDottedLineReports($dottedLineReports)
  {
    $this->dottedLineReports = $dottedLineReports;
  }
  
  public function getDottedLineReports()
  {
    return $this->dottedLineReports;
  }
  
  public function setEmails($emails)
  {
    $this->emails = $emails;
  }
  
  public function getEmails()
  {
    return $this->emails;
  }
  
  public function setEmployeeId($employeeId)
  {
    $this->employeeId = $employeeId;
  }
  
  public function getEmployeeId()
  {
    return $this->employeeId;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setFtePermille($ftePermille)
  {
    $this->ftePermille = $ftePermille;
  }
  
  public function getFtePermille()
  {
    return $this->ftePermille;
  }
  
  public function setGeoLocation(MapInfo $geoLocation)
  {
    $this->geoLocation = $geoLocation;
  }
  
  public function getGeoLocation()
  {
    return $this->geoLocation;
  }
  
  public function setGmailUrl($gmailUrl)
  {
    $this->gmailUrl = $gmailUrl;
  }
  
  public function getGmailUrl()
  {
    return $this->gmailUrl;
  }
  
  public function setJobTitle($jobTitle)
  {
    $this->jobTitle = $jobTitle;
  }
  
  public function getJobTitle()
  {
    return $this->jobTitle;
  }
  
  public function setKeywordTypes($keywordTypes)
  {
    $this->keywordTypes = $keywordTypes;
  }
  
  public function getKeywordTypes()
  {
    return $this->keywordTypes;
  }
  
  public function setKeywords($keywords)
  {
    $this->keywords = $keywords;
  }
  
  public function getKeywords()
  {
    return $this->keywords;
  }
  
  public function setLinks($links)
  {
    $this->links = $links;
  }
  
  public function getLinks()
  {
    return $this->links;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setManagers($managers)
  {
    $this->managers = $managers;
  }
  
  public function getManagers()
  {
    return $this->managers;
  }
  
  public function setMission($mission)
  {
    $this->mission = $mission;
  }
  
  public function getMission()
  {
    return $this->mission;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOfficeLocation($officeLocation)
  {
    $this->officeLocation = $officeLocation;
  }
  
  public function getOfficeLocation()
  {
    return $this->officeLocation;
  }
  
  public function setPersonId($personId)
  {
    $this->personId = $personId;
  }
  
  public function getPersonId()
  {
    return $this->personId;
  }
  
  public function setPhoneNumbers($phoneNumbers)
  {
    $this->phoneNumbers = $phoneNumbers;
  }
  
  public function getPhoneNumbers()
  {
    return $this->phoneNumbers;
  }
  
  public function setPhotoUrl(SafeUrlProto $photoUrl)
  {
    $this->photoUrl = $photoUrl;
  }
  
  public function getPhotoUrl()
  {
    return $this->photoUrl;
  }
  
  public function setPostalAddress($postalAddress)
  {
    $this->postalAddress = $postalAddress;
  }
  
  public function getPostalAddress()
  {
    return $this->postalAddress;
  }
  
  public function setTotalDirectReportsCount($totalDirectReportsCount)
  {
    $this->totalDirectReportsCount = $totalDirectReportsCount;
  }
  
  public function getTotalDirectReportsCount()
  {
    return $this->totalDirectReportsCount;
  }
  
  public function setTotalDlrCount($totalDlrCount)
  {
    $this->totalDlrCount = $totalDlrCount;
  }
  
  public function getTotalDlrCount()
  {
    return $this->totalDlrCount;
  }
  
  public function setTotalFteCount($totalFteCount)
  {
    $this->totalFteCount = $totalFteCount;
  }
  
  public function getTotalFteCount()
  {
    return $this->totalFteCount;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
  
  public function setWaldoComeBackTime($waldoComeBackTime)
  {
    $this->waldoComeBackTime = $waldoComeBackTime;
  }
  
  public function getWaldoComeBackTime()
  {
    return $this->waldoComeBackTime;
  }
}


class_alias(PersonCore::class, 'Google_Service_CloudSearch_PersonCore');
