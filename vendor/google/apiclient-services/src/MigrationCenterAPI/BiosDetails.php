<?php


namespace Google\Service\MigrationCenterAPI;

class BiosDetails extends \Google\Model
{
  
  public $biosName;
  
  public $id;
  
  public $manufacturer;
  protected $releaseDateType = Date::class;
  protected $releaseDateDataType = '';
  
  public $smbiosUuid;
  
  public $version;

  
  public function setBiosName($biosName)
  {
    $this->biosName = $biosName;
  }
  
  public function getBiosName()
  {
    return $this->biosName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setManufacturer($manufacturer)
  {
    $this->manufacturer = $manufacturer;
  }
  
  public function getManufacturer()
  {
    return $this->manufacturer;
  }
  
  public function setReleaseDate(Date $releaseDate)
  {
    $this->releaseDate = $releaseDate;
  }
  
  public function getReleaseDate()
  {
    return $this->releaseDate;
  }
  
  public function setSmbiosUuid($smbiosUuid)
  {
    $this->smbiosUuid = $smbiosUuid;
  }
  
  public function getSmbiosUuid()
  {
    return $this->smbiosUuid;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(BiosDetails::class, 'Google_Service_MigrationCenterAPI_BiosDetails');
