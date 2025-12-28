<?php


namespace Google\Service\CivicInfo;

class CivicinfoSchemaV2AdministrationRegion extends \Google\Collection
{
  protected $collection_key = 'sources';
  protected $internal_gapi_mappings = [
        "localJurisdiction" => "local_jurisdiction",
  ];
  protected $electionAdministrationBodyType = CivicinfoSchemaV2AdministrativeBody::class;
  protected $electionAdministrationBodyDataType = '';
  protected $localJurisdictionType = CivicinfoSchemaV2AdministrationRegion::class;
  protected $localJurisdictionDataType = '';
  
  public $name;
  protected $sourcesType = CivicinfoSchemaV2Source::class;
  protected $sourcesDataType = 'array';

  
  public function setElectionAdministrationBody(CivicinfoSchemaV2AdministrativeBody $electionAdministrationBody)
  {
    $this->electionAdministrationBody = $electionAdministrationBody;
  }
  
  public function getElectionAdministrationBody()
  {
    return $this->electionAdministrationBody;
  }
  
  public function setLocalJurisdiction(CivicinfoSchemaV2AdministrationRegion $localJurisdiction)
  {
    $this->localJurisdiction = $localJurisdiction;
  }
  
  public function getLocalJurisdiction()
  {
    return $this->localJurisdiction;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(CivicinfoSchemaV2AdministrationRegion::class, 'Google_Service_CivicInfo_CivicinfoSchemaV2AdministrationRegion');
