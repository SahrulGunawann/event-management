<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickPeopleAnswerDisambiguationInfoDisambiguationPerson extends \Google\Model
{
  protected $personType = EnterpriseTopazSidekickCommonPerson::class;
  protected $personDataType = '';
  
  public $query;

  
  public function setPerson(EnterpriseTopazSidekickCommonPerson $person)
  {
    $this->person = $person;
  }
  
  public function getPerson()
  {
    return $this->person;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(EnterpriseTopazSidekickPeopleAnswerDisambiguationInfoDisambiguationPerson::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickPeopleAnswerDisambiguationInfoDisambiguationPerson');
