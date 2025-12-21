<?php


namespace Google\Service\CivicInfo;

class ElectionsQueryResponse extends \Google\Collection
{
  protected $collection_key = 'elections';
  protected $electionsType = Election::class;
  protected $electionsDataType = 'array';
  
  public $kind;

  
  public function setElections($elections)
  {
    $this->elections = $elections;
  }
  
  public function getElections()
  {
    return $this->elections;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ElectionsQueryResponse::class, 'Google_Service_CivicInfo_ElectionsQueryResponse');
