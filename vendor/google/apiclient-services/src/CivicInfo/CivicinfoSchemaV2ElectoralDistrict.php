<?php


namespace Google\Service\CivicInfo;

class CivicinfoSchemaV2ElectoralDistrict extends \Google\Model
{
  public const SCOPE_statewide = 'statewide';
  public const SCOPE_congressional = 'congressional';
  public const SCOPE_stateUpper = 'stateUpper';
  public const SCOPE_stateLower = 'stateLower';
  public const SCOPE_countywide = 'countywide';
  public const SCOPE_judicial = 'judicial';
  public const SCOPE_schoolBoard = 'schoolBoard';
  public const SCOPE_citywide = 'citywide';
  public const SCOPE_special = 'special';
  public const SCOPE_countyCouncil = 'countyCouncil';
  public const SCOPE_township = 'township';
  public const SCOPE_ward = 'ward';
  public const SCOPE_cityCouncil = 'cityCouncil';
  public const SCOPE_national = 'national';
  
  public $id;
  
  public $name;
  
  public $scope;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(CivicinfoSchemaV2ElectoralDistrict::class, 'Google_Service_CivicInfo_CivicinfoSchemaV2ElectoralDistrict');
