<?php


namespace Google\Service\PeopleService;

class ContactGroup extends \Google\Collection
{
  
  public const GROUP_TYPE_GROUP_TYPE_UNSPECIFIED = 'GROUP_TYPE_UNSPECIFIED';
  
  public const GROUP_TYPE_USER_CONTACT_GROUP = 'USER_CONTACT_GROUP';
  
  public const GROUP_TYPE_SYSTEM_CONTACT_GROUP = 'SYSTEM_CONTACT_GROUP';
  protected $collection_key = 'memberResourceNames';
  protected $clientDataType = GroupClientData::class;
  protected $clientDataDataType = 'array';
  
  public $etag;
  
  public $formattedName;
  
  public $groupType;
  
  public $memberCount;
  
  public $memberResourceNames;
  protected $metadataType = ContactGroupMetadata::class;
  protected $metadataDataType = '';
  
  public $name;
  
  public $resourceName;

  
  public function setClientData($clientData)
  {
    $this->clientData = $clientData;
  }
  
  public function getClientData()
  {
    return $this->clientData;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFormattedName($formattedName)
  {
    $this->formattedName = $formattedName;
  }
  
  public function getFormattedName()
  {
    return $this->formattedName;
  }
  
  public function setGroupType($groupType)
  {
    $this->groupType = $groupType;
  }
  
  public function getGroupType()
  {
    return $this->groupType;
  }
  
  public function setMemberCount($memberCount)
  {
    $this->memberCount = $memberCount;
  }
  
  public function getMemberCount()
  {
    return $this->memberCount;
  }
  
  public function setMemberResourceNames($memberResourceNames)
  {
    $this->memberResourceNames = $memberResourceNames;
  }
  
  public function getMemberResourceNames()
  {
    return $this->memberResourceNames;
  }
  
  public function setMetadata(ContactGroupMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(ContactGroup::class, 'Google_Service_PeopleService_ContactGroup');
