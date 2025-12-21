<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickPersonProfileCard extends \Google\Collection
{
  protected $collection_key = 'relatedPeople';
  protected $relatedPeopleType = EnterpriseTopazSidekickPersonProfileCardRelatedPeople::class;
  protected $relatedPeopleDataType = 'array';
  protected $subjectType = EnterpriseTopazSidekickCommonPerson::class;
  protected $subjectDataType = '';

  
  public function setRelatedPeople($relatedPeople)
  {
    $this->relatedPeople = $relatedPeople;
  }
  
  public function getRelatedPeople()
  {
    return $this->relatedPeople;
  }
  
  public function setSubject(EnterpriseTopazSidekickCommonPerson $subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
}


class_alias(EnterpriseTopazSidekickPersonProfileCard::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickPersonProfileCard');
