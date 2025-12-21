<?php


namespace Google\Service\CloudSearch;

class PeoplePromotionCard extends \Google\Collection
{
  protected $collection_key = 'people';
  protected $peopleType = PersonCore::class;
  protected $peopleDataType = 'array';

  
  public function setPeople($people)
  {
    $this->people = $people;
  }
  
  public function getPeople()
  {
    return $this->people;
  }
}


class_alias(PeoplePromotionCard::class, 'Google_Service_CloudSearch_PeoplePromotionCard');
