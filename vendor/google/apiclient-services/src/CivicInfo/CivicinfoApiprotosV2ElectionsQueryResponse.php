<?php


namespace Google\Service\CivicInfo;

class CivicinfoApiprotosV2ElectionsQueryResponse extends \Google\Collection
{
  protected $collection_key = 'elections';
  protected $electionsType = CivicinfoSchemaV2Election::class;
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


class_alias(CivicinfoApiprotosV2ElectionsQueryResponse::class, 'Google_Service_CivicInfo_CivicinfoApiprotosV2ElectionsQueryResponse');
