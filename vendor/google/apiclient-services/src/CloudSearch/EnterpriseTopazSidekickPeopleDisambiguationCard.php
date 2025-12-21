<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickPeopleDisambiguationCard extends \Google\Collection
{
  protected $collection_key = 'person';
  protected $personType = EnterpriseTopazSidekickCommonPerson::class;
  protected $personDataType = 'array';

  
  public function setPerson($person)
  {
    $this->person = $person;
  }
  
  public function getPerson()
  {
    return $this->person;
  }
}


class_alias(EnterpriseTopazSidekickPeopleDisambiguationCard::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickPeopleDisambiguationCard');
