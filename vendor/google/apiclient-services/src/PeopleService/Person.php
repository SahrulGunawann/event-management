<?php


namespace Google\Service\PeopleService;

class Person extends \Google\Collection
{
  
  public const AGE_RANGE_AGE_RANGE_UNSPECIFIED = 'AGE_RANGE_UNSPECIFIED';
  
  public const AGE_RANGE_LESS_THAN_EIGHTEEN = 'LESS_THAN_EIGHTEEN';
  
  public const AGE_RANGE_EIGHTEEN_TO_TWENTY = 'EIGHTEEN_TO_TWENTY';
  
  public const AGE_RANGE_TWENTY_ONE_OR_OLDER = 'TWENTY_ONE_OR_OLDER';
  protected $collection_key = 'userDefined';
  protected $addressesType = Address::class;
  protected $addressesDataType = 'array';
  
  public $ageRange;
  protected $ageRangesType = AgeRangeType::class;
  protected $ageRangesDataType = 'array';
  protected $biographiesType = Biography::class;
  protected $biographiesDataType = 'array';
  protected $birthdaysType = Birthday::class;
  protected $birthdaysDataType = 'array';
  protected $braggingRightsType = BraggingRights::class;
  protected $braggingRightsDataType = 'array';
  protected $calendarUrlsType = CalendarUrl::class;
  protected $calendarUrlsDataType = 'array';
  protected $clientDataType = ClientData::class;
  protected $clientDataDataType = 'array';
  protected $coverPhotosType = CoverPhoto::class;
  protected $coverPhotosDataType = 'array';
  protected $emailAddressesType = EmailAddress::class;
  protected $emailAddressesDataType = 'array';
  
  public $etag;
  protected $eventsType = Event::class;
  protected $eventsDataType = 'array';
  protected $externalIdsType = ExternalId::class;
  protected $externalIdsDataType = 'array';
  protected $fileAsesType = FileAs::class;
  protected $fileAsesDataType = 'array';
  protected $gendersType = Gender::class;
  protected $gendersDataType = 'array';
  protected $imClientsType = ImClient::class;
  protected $imClientsDataType = 'array';
  protected $interestsType = Interest::class;
  protected $interestsDataType = 'array';
  protected $localesType = Locale::class;
  protected $localesDataType = 'array';
  protected $locationsType = Location::class;
  protected $locationsDataType = 'array';
  protected $membershipsType = Membership::class;
  protected $membershipsDataType = 'array';
  protected $metadataType = PersonMetadata::class;
  protected $metadataDataType = '';
  protected $miscKeywordsType = MiscKeyword::class;
  protected $miscKeywordsDataType = 'array';
  protected $namesType = Name::class;
  protected $namesDataType = 'array';
  protected $nicknamesType = Nickname::class;
  protected $nicknamesDataType = 'array';
  protected $occupationsType = Occupation::class;
  protected $occupationsDataType = 'array';
  protected $organizationsType = Organization::class;
  protected $organizationsDataType = 'array';
  protected $phoneNumbersType = PhoneNumber::class;
  protected $phoneNumbersDataType = 'array';
  protected $photosType = Photo::class;
  protected $photosDataType = 'array';
  protected $relationsType = Relation::class;
  protected $relationsDataType = 'array';
  protected $relationshipInterestsType = RelationshipInterest::class;
  protected $relationshipInterestsDataType = 'array';
  protected $relationshipStatusesType = RelationshipStatus::class;
  protected $relationshipStatusesDataType = 'array';
  protected $residencesType = Residence::class;
  protected $residencesDataType = 'array';
  
  public $resourceName;
  protected $sipAddressesType = SipAddress::class;
  protected $sipAddressesDataType = 'array';
  protected $skillsType = Skill::class;
  protected $skillsDataType = 'array';
  protected $taglinesType = Tagline::class;
  protected $taglinesDataType = 'array';
  protected $urlsType = Url::class;
  protected $urlsDataType = 'array';
  protected $userDefinedType = UserDefined::class;
  protected $userDefinedDataType = 'array';

  
  public function setAddresses($addresses)
  {
    $this->addresses = $addresses;
  }
  
  public function getAddresses()
  {
    return $this->addresses;
  }
  
  public function setAgeRange($ageRange)
  {
    $this->ageRange = $ageRange;
  }
  
  public function getAgeRange()
  {
    return $this->ageRange;
  }
  
  public function setAgeRanges($ageRanges)
  {
    $this->ageRanges = $ageRanges;
  }
  
  public function getAgeRanges()
  {
    return $this->ageRanges;
  }
  
  public function setBiographies($biographies)
  {
    $this->biographies = $biographies;
  }
  
  public function getBiographies()
  {
    return $this->biographies;
  }
  
  public function setBirthdays($birthdays)
  {
    $this->birthdays = $birthdays;
  }
  
  public function getBirthdays()
  {
    return $this->birthdays;
  }
  
  public function setBraggingRights($braggingRights)
  {
    $this->braggingRights = $braggingRights;
  }
  
  public function getBraggingRights()
  {
    return $this->braggingRights;
  }
  
  public function setCalendarUrls($calendarUrls)
  {
    $this->calendarUrls = $calendarUrls;
  }
  
  public function getCalendarUrls()
  {
    return $this->calendarUrls;
  }
  
  public function setClientData($clientData)
  {
    $this->clientData = $clientData;
  }
  
  public function getClientData()
  {
    return $this->clientData;
  }
  
  public function setCoverPhotos($coverPhotos)
  {
    $this->coverPhotos = $coverPhotos;
  }
  
  public function getCoverPhotos()
  {
    return $this->coverPhotos;
  }
  
  public function setEmailAddresses($emailAddresses)
  {
    $this->emailAddresses = $emailAddresses;
  }
  
  public function getEmailAddresses()
  {
    return $this->emailAddresses;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
  
  public function setExternalIds($externalIds)
  {
    $this->externalIds = $externalIds;
  }
  
  public function getExternalIds()
  {
    return $this->externalIds;
  }
  
  public function setFileAses($fileAses)
  {
    $this->fileAses = $fileAses;
  }
  
  public function getFileAses()
  {
    return $this->fileAses;
  }
  
  public function setGenders($genders)
  {
    $this->genders = $genders;
  }
  
  public function getGenders()
  {
    return $this->genders;
  }
  
  public function setImClients($imClients)
  {
    $this->imClients = $imClients;
  }
  
  public function getImClients()
  {
    return $this->imClients;
  }
  
  public function setInterests($interests)
  {
    $this->interests = $interests;
  }
  
  public function getInterests()
  {
    return $this->interests;
  }
  
  public function setLocales($locales)
  {
    $this->locales = $locales;
  }
  
  public function getLocales()
  {
    return $this->locales;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setMemberships($memberships)
  {
    $this->memberships = $memberships;
  }
  
  public function getMemberships()
  {
    return $this->memberships;
  }
  
  public function setMetadata(PersonMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMiscKeywords($miscKeywords)
  {
    $this->miscKeywords = $miscKeywords;
  }
  
  public function getMiscKeywords()
  {
    return $this->miscKeywords;
  }
  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
  
  public function setNicknames($nicknames)
  {
    $this->nicknames = $nicknames;
  }
  
  public function getNicknames()
  {
    return $this->nicknames;
  }
  
  public function setOccupations($occupations)
  {
    $this->occupations = $occupations;
  }
  
  public function getOccupations()
  {
    return $this->occupations;
  }
  
  public function setOrganizations($organizations)
  {
    $this->organizations = $organizations;
  }
  
  public function getOrganizations()
  {
    return $this->organizations;
  }
  
  public function setPhoneNumbers($phoneNumbers)
  {
    $this->phoneNumbers = $phoneNumbers;
  }
  
  public function getPhoneNumbers()
  {
    return $this->phoneNumbers;
  }
  
  public function setPhotos($photos)
  {
    $this->photos = $photos;
  }
  
  public function getPhotos()
  {
    return $this->photos;
  }
  
  public function setRelations($relations)
  {
    $this->relations = $relations;
  }
  
  public function getRelations()
  {
    return $this->relations;
  }
  
  public function setRelationshipInterests($relationshipInterests)
  {
    $this->relationshipInterests = $relationshipInterests;
  }
  
  public function getRelationshipInterests()
  {
    return $this->relationshipInterests;
  }
  
  public function setRelationshipStatuses($relationshipStatuses)
  {
    $this->relationshipStatuses = $relationshipStatuses;
  }
  
  public function getRelationshipStatuses()
  {
    return $this->relationshipStatuses;
  }
  
  public function setResidences($residences)
  {
    $this->residences = $residences;
  }
  
  public function getResidences()
  {
    return $this->residences;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setSipAddresses($sipAddresses)
  {
    $this->sipAddresses = $sipAddresses;
  }
  
  public function getSipAddresses()
  {
    return $this->sipAddresses;
  }
  
  public function setSkills($skills)
  {
    $this->skills = $skills;
  }
  
  public function getSkills()
  {
    return $this->skills;
  }
  
  public function setTaglines($taglines)
  {
    $this->taglines = $taglines;
  }
  
  public function getTaglines()
  {
    return $this->taglines;
  }
  
  public function setUrls($urls)
  {
    $this->urls = $urls;
  }
  
  public function getUrls()
  {
    return $this->urls;
  }
  
  public function setUserDefined($userDefined)
  {
    $this->userDefined = $userDefined;
  }
  
  public function getUserDefined()
  {
    return $this->userDefined;
  }
}


class_alias(Person::class, 'Google_Service_PeopleService_Person');
