<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickPersonProfileCardRelatedPeople extends \Google\Collection
{
  public const RELATION_UNKNOWN = 'UNKNOWN';
  public const RELATION_MANAGER = 'MANAGER';
  public const RELATION_DIRECT_REPORT = 'DIRECT_REPORT';
  protected $collection_key = 'relatedPerson';
  protected $relatedPersonType = EnterpriseTopazSidekickCommonPerson::class;
  protected $relatedPersonDataType = 'array';
  
  public $relation;

  
  public function setRelatedPerson($relatedPerson)
  {
    $this->relatedPerson = $relatedPerson;
  }
  
  public function getRelatedPerson()
  {
    return $this->relatedPerson;
  }
  
  public function setRelation($relation)
  {
    $this->relation = $relation;
  }
  
  public function getRelation()
  {
    return $this->relation;
  }
}


class_alias(EnterpriseTopazSidekickPersonProfileCardRelatedPeople::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickPersonProfileCardRelatedPeople');
