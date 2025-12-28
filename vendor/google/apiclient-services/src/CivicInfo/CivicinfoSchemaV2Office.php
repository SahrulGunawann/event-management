<?php


namespace Google\Service\CivicInfo;

class CivicinfoSchemaV2Office extends \Google\Collection
{
  protected $collection_key = 'sources';
  
  public $divisionId;
  
  public $levels;
  
  public $name;
  
  public $officialIndices;
  
  public $roles;
  protected $sourcesType = CivicinfoSchemaV2Source::class;
  protected $sourcesDataType = 'array';

  
  public function setDivisionId($divisionId)
  {
    $this->divisionId = $divisionId;
  }
  
  public function getDivisionId()
  {
    return $this->divisionId;
  }
  
  public function setLevels($levels)
  {
    $this->levels = $levels;
  }
  
  public function getLevels()
  {
    return $this->levels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOfficialIndices($officialIndices)
  {
    $this->officialIndices = $officialIndices;
  }
  
  public function getOfficialIndices()
  {
    return $this->officialIndices;
  }
  
  public function setRoles($roles)
  {
    $this->roles = $roles;
  }
  
  public function getRoles()
  {
    return $this->roles;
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


class_alias(CivicinfoSchemaV2Office::class, 'Google_Service_CivicInfo_CivicinfoSchemaV2Office');
