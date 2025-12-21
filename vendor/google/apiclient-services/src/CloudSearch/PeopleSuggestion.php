<?php


namespace Google\Service\CloudSearch;

class PeopleSuggestion extends \Google\Model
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


class_alias(PeopleSuggestion::class, 'Google_Service_CloudSearch_PeopleSuggestion');
