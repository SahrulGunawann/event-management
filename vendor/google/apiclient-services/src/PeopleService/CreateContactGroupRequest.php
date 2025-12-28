<?php


namespace Google\Service\PeopleService;

class CreateContactGroupRequest extends \Google\Model
{
  protected $contactGroupType = ContactGroup::class;
  protected $contactGroupDataType = '';
  
  public $readGroupFields;

  
  public function setContactGroup(ContactGroup $contactGroup)
  {
    $this->contactGroup = $contactGroup;
  }
  
  public function getContactGroup()
  {
    return $this->contactGroup;
  }
  
  public function setReadGroupFields($readGroupFields)
  {
    $this->readGroupFields = $readGroupFields;
  }
  
  public function getReadGroupFields()
  {
    return $this->readGroupFields;
  }
}


class_alias(CreateContactGroupRequest::class, 'Google_Service_PeopleService_CreateContactGroupRequest');
