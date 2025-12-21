<?php


namespace Google\Service\Calendar;

class ConferenceData extends \Google\Collection
{
  protected $collection_key = 'entryPoints';
  
  public $conferenceId;
  protected $conferenceSolutionType = ConferenceSolution::class;
  protected $conferenceSolutionDataType = '';
  protected $createRequestType = CreateConferenceRequest::class;
  protected $createRequestDataType = '';
  protected $entryPointsType = EntryPoint::class;
  protected $entryPointsDataType = 'array';
  
  public $notes;
  protected $parametersType = ConferenceParameters::class;
  protected $parametersDataType = '';
  
  public $signature;

  
  public function setConferenceId($conferenceId)
  {
    $this->conferenceId = $conferenceId;
  }
  
  public function getConferenceId()
  {
    return $this->conferenceId;
  }
  
  public function setConferenceSolution(ConferenceSolution $conferenceSolution)
  {
    $this->conferenceSolution = $conferenceSolution;
  }
  
  public function getConferenceSolution()
  {
    return $this->conferenceSolution;
  }
  
  public function setCreateRequest(CreateConferenceRequest $createRequest)
  {
    $this->createRequest = $createRequest;
  }
  
  public function getCreateRequest()
  {
    return $this->createRequest;
  }
  
  public function setEntryPoints($entryPoints)
  {
    $this->entryPoints = $entryPoints;
  }
  
  public function getEntryPoints()
  {
    return $this->entryPoints;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
  
  public function setParameters(ConferenceParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setSignature($signature)
  {
    $this->signature = $signature;
  }
  
  public function getSignature()
  {
    return $this->signature;
  }
}


class_alias(ConferenceData::class, 'Google_Service_Calendar_ConferenceData');
