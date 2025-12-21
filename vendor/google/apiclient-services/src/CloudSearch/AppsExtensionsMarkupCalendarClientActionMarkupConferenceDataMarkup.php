<?php


namespace Google\Service\CloudSearch;

class AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkup extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $conferenceId;
  
  public $conferenceSolutionId;
  protected $entryPointsType = AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkupEntryPointMarkup::class;
  protected $entryPointsDataType = 'array';
  protected $errorType = AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkupError::class;
  protected $errorDataType = '';
  
  public $note;
  protected $parametersType = AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkupParameter::class;
  protected $parametersDataType = 'array';

  
  public function setConferenceId($conferenceId)
  {
    $this->conferenceId = $conferenceId;
  }
  
  public function getConferenceId()
  {
    return $this->conferenceId;
  }
  
  public function setConferenceSolutionId($conferenceSolutionId)
  {
    $this->conferenceSolutionId = $conferenceSolutionId;
  }
  
  public function getConferenceSolutionId()
  {
    return $this->conferenceSolutionId;
  }
  
  public function setEntryPoints($entryPoints)
  {
    $this->entryPoints = $entryPoints;
  }
  
  public function getEntryPoints()
  {
    return $this->entryPoints;
  }
  
  public function setError(AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkupError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setNote($note)
  {
    $this->note = $note;
  }
  
  public function getNote()
  {
    return $this->note;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkup::class, 'Google_Service_CloudSearch_AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkup');
