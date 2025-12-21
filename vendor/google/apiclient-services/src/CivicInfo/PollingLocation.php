<?php


namespace Google\Service\CivicInfo;

class PollingLocation extends \Google\Collection
{
  protected $collection_key = 'sources';
  protected $addressType = SimpleAddressType::class;
  protected $addressDataType = '';
  
  public $endDate;
  public $latitude;
  public $longitude;
  
  public $name;
  
  public $notes;
  
  public $pollingHours;
  protected $sourcesType = Source::class;
  protected $sourcesDataType = 'array';
  
  public $startDate;
  
  public $voterServices;

  
  public function setAddress(SimpleAddressType $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  public function setLatitude($latitude)
  {
    $this->latitude = $latitude;
  }
  public function getLatitude()
  {
    return $this->latitude;
  }
  public function setLongitude($longitude)
  {
    $this->longitude = $longitude;
  }
  public function getLongitude()
  {
    return $this->longitude;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
  
  public function setPollingHours($pollingHours)
  {
    $this->pollingHours = $pollingHours;
  }
  
  public function getPollingHours()
  {
    return $this->pollingHours;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setVoterServices($voterServices)
  {
    $this->voterServices = $voterServices;
  }
  
  public function getVoterServices()
  {
    return $this->voterServices;
  }
}


class_alias(PollingLocation::class, 'Google_Service_CivicInfo_PollingLocation');
