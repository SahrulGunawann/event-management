<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1Contacts extends \Google\Collection
{
  protected $collection_key = 'people';
  protected $peopleType = GoogleCloudDatacatalogV1ContactsPerson::class;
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


class_alias(GoogleCloudDatacatalogV1Contacts::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1Contacts');
