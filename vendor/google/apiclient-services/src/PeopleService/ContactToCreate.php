<?php


namespace Google\Service\PeopleService;

class ContactToCreate extends \Google\Model
{
  protected $contactPersonType = Person::class;
  protected $contactPersonDataType = '';

  
  public function setContactPerson(Person $contactPerson)
  {
    $this->contactPerson = $contactPerson;
  }
  
  public function getContactPerson()
  {
    return $this->contactPerson;
  }
}


class_alias(ContactToCreate::class, 'Google_Service_PeopleService_ContactToCreate');
