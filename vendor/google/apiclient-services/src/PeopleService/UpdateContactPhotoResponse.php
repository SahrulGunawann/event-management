<?php


namespace Google\Service\PeopleService;

class UpdateContactPhotoResponse extends \Google\Model
{
  protected $personType = Person::class;
  protected $personDataType = '';

  
  public function setPerson(Person $person)
  {
    $this->person = $person;
  }
  
  public function getPerson()
  {
    return $this->person;
  }
}


class_alias(UpdateContactPhotoResponse::class, 'Google_Service_PeopleService_UpdateContactPhotoResponse');
