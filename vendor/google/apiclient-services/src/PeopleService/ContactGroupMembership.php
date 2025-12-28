<?php


namespace Google\Service\PeopleService;

class ContactGroupMembership extends \Google\Model
{
  
  public $contactGroupId;
  
  public $contactGroupResourceName;

  
  public function setContactGroupId($contactGroupId)
  {
    $this->contactGroupId = $contactGroupId;
  }
  
  public function getContactGroupId()
  {
    return $this->contactGroupId;
  }
  
  public function setContactGroupResourceName($contactGroupResourceName)
  {
    $this->contactGroupResourceName = $contactGroupResourceName;
  }
  
  public function getContactGroupResourceName()
  {
    return $this->contactGroupResourceName;
  }
}


class_alias(ContactGroupMembership::class, 'Google_Service_PeopleService_ContactGroupMembership');
