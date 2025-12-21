<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1EntryGroup extends \Google\Model
{
  protected $dataCatalogTimestampsType = GoogleCloudDatacatalogV1SystemTimestamps::class;
  protected $dataCatalogTimestampsDataType = '';
  
  public $description;
  
  public $displayName;
  
  public $name;
  
  public $transferredToDataplex;

  
  public function setDataCatalogTimestamps(GoogleCloudDatacatalogV1SystemTimestamps $dataCatalogTimestamps)
  {
    $this->dataCatalogTimestamps = $dataCatalogTimestamps;
  }
  
  public function getDataCatalogTimestamps()
  {
    return $this->dataCatalogTimestamps;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTransferredToDataplex($transferredToDataplex)
  {
    $this->transferredToDataplex = $transferredToDataplex;
  }
  
  public function getTransferredToDataplex()
  {
    return $this->transferredToDataplex;
  }
}


class_alias(GoogleCloudDatacatalogV1EntryGroup::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1EntryGroup');
