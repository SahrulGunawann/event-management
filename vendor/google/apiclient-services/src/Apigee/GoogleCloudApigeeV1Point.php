<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Point extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $id;
  protected $resultsType = GoogleCloudApigeeV1Result::class;
  protected $resultsDataType = 'array';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(GoogleCloudApigeeV1Point::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Point');
