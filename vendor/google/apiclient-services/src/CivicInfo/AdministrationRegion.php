<?php


namespace Google\Service\CivicInfo;

class AdministrationRegion extends \Google\Collection
{
  protected $collection_key = 'sources';
  protected $internal_gapi_mappings = [
        "localJurisdiction" => "local_jurisdiction",
  ];
  protected $electionAdministrationBodyType = AdministrativeBody::class;
  protected $electionAdministrationBodyDataType = '';
  protected $localJurisdictionType = AdministrationRegion::class;
  protected $localJurisdictionDataType = '';
  
  public $name;
  protected $sourcesType = Source::class;
  protected $sourcesDataType = 'array';

  
  public function setElectionAdministrationBody(AdministrativeBody $electionAdministrationBody)
  {
    $this->electionAdministrationBody = $electionAdministrationBody;
  }
  
  public function getElectionAdministrationBody()
  {
    return $this->electionAdministrationBody;
  }
  
  public function setLocalJurisdiction(AdministrationRegion $localJurisdiction)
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


class_alias(AdministrationRegion::class, 'Google_Service_CivicInfo_AdministrationRegion');
