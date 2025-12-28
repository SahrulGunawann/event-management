<?php


namespace Google\Service\CloudSearch;

class StructuredResult extends \Google\Model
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


class_alias(StructuredResult::class, 'Google_Service_CloudSearch_StructuredResult');
