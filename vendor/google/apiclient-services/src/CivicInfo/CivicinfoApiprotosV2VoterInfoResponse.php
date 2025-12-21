<?php


namespace Google\Service\CivicInfo;

class CivicinfoApiprotosV2VoterInfoResponse extends \Google\Collection
{
  protected $collection_key = 'state';
  protected $contestsType = CivicinfoSchemaV2Contest::class;
  protected $contestsDataType = 'array';
  protected $dropOffLocationsType = CivicinfoSchemaV2PollingLocation::class;
  protected $dropOffLocationsDataType = 'array';
  protected $earlyVoteSitesType = CivicinfoSchemaV2PollingLocation::class;
  protected $earlyVoteSitesDataType = 'array';
  protected $electionType = CivicinfoSchemaV2Election::class;
  protected $electionDataType = '';
  
  public $kind;
  
  public $mailOnly;
  protected $normalizedInputType = CivicinfoSchemaV2SimpleAddressType::class;
  protected $normalizedInputDataType = '';
  protected $otherElectionsType = CivicinfoSchemaV2Election::class;
  protected $otherElectionsDataType = 'array';
  protected $pollingLocationsType = CivicinfoSchemaV2PollingLocation::class;
  protected $pollingLocationsDataType = 'array';
  
  public $precinctId;
  protected $precinctsType = CivicinfoSchemaV2Precinct::class;
  protected $precinctsDataType = 'array';
  protected $stateType = CivicinfoSchemaV2AdministrationRegion::class;
  protected $stateDataType = 'array';

  
  public function setContests($contests)
  {
    $this->contests = $contests;
  }
  
  public function getContests()
  {
    return $this->contests;
  }
  
  public function setDropOffLocations($dropOffLocations)
  {
    $this->dropOffLocations = $dropOffLocations;
  }
  
  public function getDropOffLocations()
  {
    return $this->dropOffLocations;
  }
  
  public function setEarlyVoteSites($earlyVoteSites)
  {
    $this->earlyVoteSites = $earlyVoteSites;
  }
  
  public function getEarlyVoteSites()
  {
    return $this->earlyVoteSites;
  }
  
  public function setElection(CivicinfoSchemaV2Election $election)
  {
    $this->election = $election;
  }
  
  public function getElection()
  {
    return $this->election;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMailOnly($mailOnly)
  {
    $this->mailOnly = $mailOnly;
  }
  
  public function getMailOnly()
  {
    return $this->mailOnly;
  }
  
  public function setNormalizedInput(CivicinfoSchemaV2SimpleAddressType $normalizedInput)
  {
    $this->normalizedInput = $normalizedInput;
  }
  
  public function getNormalizedInput()
  {
    return $this->normalizedInput;
  }
  
  public function setOtherElections($otherElections)
  {
    $this->otherElections = $otherElections;
  }
  
  public function getOtherElections()
  {
    return $this->otherElections;
  }
  
  public function setPollingLocations($pollingLocations)
  {
    $this->pollingLocations = $pollingLocations;
  }
  
  public function getPollingLocations()
  {
    return $this->pollingLocations;
  }
  
  public function setPrecinctId($precinctId)
  {
    $this->precinctId = $precinctId;
  }
  
  public function getPrecinctId()
  {
    return $this->precinctId;
  }
  
  public function setPrecincts($precincts)
  {
    $this->precincts = $precincts;
  }
  
  public function getPrecincts()
  {
    return $this->precincts;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(CivicinfoApiprotosV2VoterInfoResponse::class, 'Google_Service_CivicInfo_CivicinfoApiprotosV2VoterInfoResponse');
