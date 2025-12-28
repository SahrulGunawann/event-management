<?php


namespace Google\Service\PeopleService;

class BatchCreateContactsResponse extends \Google\Collection
{
  protected $collection_key = 'createdPeople';
  protected $createdPeopleType = PersonResponse::class;
  protected $createdPeopleDataType = 'array';

  
  public function setCreatedPeople($createdPeople)
  {
    $this->createdPeople = $createdPeople;
  }
  
  public function getCreatedPeople()
  {
    return $this->createdPeople;
  }
}


class_alias(BatchCreateContactsResponse::class, 'Google_Service_PeopleService_BatchCreateContactsResponse');
