<?php


namespace Google\Service\Appengine;

class DomainMapping extends \Google\Collection
{
  protected $collection_key = 'resourceRecords';
  
  public $id;
  
  public $name;
  protected $resourceRecordsType = ResourceRecord::class;
  protected $resourceRecordsDataType = 'array';
  protected $sslSettingsType = SslSettings::class;
  protected $sslSettingsDataType = '';

  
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
  
  public function setResourceRecords($resourceRecords)
  {
    $this->resourceRecords = $resourceRecords;
  }
  
  public function getResourceRecords()
  {
    return $this->resourceRecords;
  }
  
  public function setSslSettings(SslSettings $sslSettings)
  {
    $this->sslSettings = $sslSettings;
  }
  
  public function getSslSettings()
  {
    return $this->sslSettings;
  }
}


class_alias(DomainMapping::class, 'Google_Service_Appengine_DomainMapping');
