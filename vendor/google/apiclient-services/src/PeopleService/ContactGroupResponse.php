<?php


namespace Google\Service\PeopleService;

class ContactGroupResponse extends \Google\Model
{
  protected $contactGroupType = ContactGroup::class;
  protected $contactGroupDataType = '';
  
  public $requestedResourceName;
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setContactGroup(ContactGroup $contactGroup)
  {
    $this->contactGroup = $contactGroup;
  }
  
  public function getContactGroup()
  {
    return $this->contactGroup;
  }
  
  public function setRequestedResourceName($requestedResourceName)
  {
    $this->requestedResourceName = $requestedResourceName;
  }
  
  public function getRequestedResourceName()
  {
    return $this->requestedResourceName;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ContactGroupResponse::class, 'Google_Service_PeopleService_ContactGroupResponse');
