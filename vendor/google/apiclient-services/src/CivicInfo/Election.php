<?php


namespace Google\Service\CivicInfo;

class Election extends \Google\Model
{
  
  public $electionDay;
  
  public $id;
  
  public $name;
  
  public $ocdDivisionId;
  
  public $shapeLookupBehavior;

  
  public function setElectionDay($electionDay)
  {
    $this->electionDay = $electionDay;
  }
  
  public function getElectionDay()
  {
    return $this->electionDay;
  }
  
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
  
  public function setOcdDivisionId($ocdDivisionId)
  {
    $this->ocdDivisionId = $ocdDivisionId;
  }
  
  public function getOcdDivisionId()
  {
    return $this->ocdDivisionId;
  }
  
  public function setShapeLookupBehavior($shapeLookupBehavior)
  {
    $this->shapeLookupBehavior = $shapeLookupBehavior;
  }
  
  public function getShapeLookupBehavior()
  {
    return $this->shapeLookupBehavior;
  }
}


class_alias(Election::class, 'Google_Service_CivicInfo_Election');
