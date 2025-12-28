<?php


namespace Google\Service\CivicInfo;

class CivicinfoSchemaV2Precinct extends \Google\Collection
{
  protected $collection_key = 'spatialBoundaryId';
  
  public $administrationRegionId;
  
  public $contestId;
  
  public $datasetId;
  
  public $earlyVoteSiteId;
  
  public $electoralDistrictId;
  
  public $id;
  
  public $mailOnly;
  
  public $name;
  
  public $number;
  
  public $ocdId;
  
  public $pollingLocationId;
  
  public $spatialBoundaryId;
  
  public $splitName;
  
  public $ward;

  
  public function setAdministrationRegionId($administrationRegionId)
  {
    $this->administrationRegionId = $administrationRegionId;
  }
  
  public function getAdministrationRegionId()
  {
    return $this->administrationRegionId;
  }
  
  public function setContestId($contestId)
  {
    $this->contestId = $contestId;
  }
  
  public function getContestId()
  {
    return $this->contestId;
  }
  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
  
  public function setEarlyVoteSiteId($earlyVoteSiteId)
  {
    $this->earlyVoteSiteId = $earlyVoteSiteId;
  }
  
  public function getEarlyVoteSiteId()
  {
    return $this->earlyVoteSiteId;
  }
  
  public function setElectoralDistrictId($electoralDistrictId)
  {
    $this->electoralDistrictId = $electoralDistrictId;
  }
  
  public function getElectoralDistrictId()
  {
    return $this->electoralDistrictId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMailOnly($mailOnly)
  {
    $this->mailOnly = $mailOnly;
  }
  
  public function getMailOnly()
  {
    return $this->mailOnly;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumber($number)
  {
    $this->number = $number;
  }
  
  public function getNumber()
  {
    return $this->number;
  }
  
  public function setOcdId($ocdId)
  {
    $this->ocdId = $ocdId;
  }
  
  public function getOcdId()
  {
    return $this->ocdId;
  }
  
  public function setPollingLocationId($pollingLocationId)
  {
    $this->pollingLocationId = $pollingLocationId;
  }
  
  public function getPollingLocationId()
  {
    return $this->pollingLocationId;
  }
  
  public function setSpatialBoundaryId($spatialBoundaryId)
  {
    $this->spatialBoundaryId = $spatialBoundaryId;
  }
  
  public function getSpatialBoundaryId()
  {
    return $this->spatialBoundaryId;
  }
  
  public function setSplitName($splitName)
  {
    $this->splitName = $splitName;
  }
  
  public function getSplitName()
  {
    return $this->splitName;
  }
  
  public function setWard($ward)
  {
    $this->ward = $ward;
  }
  
  public function getWard()
  {
    return $this->ward;
  }
}


class_alias(CivicinfoSchemaV2Precinct::class, 'Google_Service_CivicInfo_CivicinfoSchemaV2Precinct');
