<?php


namespace Google\Service\PeopleService;

class UpdateContactGroupRequest extends \Google\Model
{
  protected $contactGroupType = ContactGroup::class;
  protected $contactGroupDataType = '';
  
  public $readGroupFields;
  
  public $updateGroupFields;

  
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
  
  public function setUpdateGroupFields($updateGroupFields)
  {
    $this->updateGroupFields = $updateGroupFields;
  }
  
  public function getUpdateGroupFields()
  {
    return $this->updateGroupFields;
  }
}


class_alias(UpdateContactGroupRequest::class, 'Google_Service_PeopleService_UpdateContactGroupRequest');
