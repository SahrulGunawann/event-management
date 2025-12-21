<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1EntryGroup extends \Google\Model
{
  protected $dataCatalogTimestampsType = GoogleCloudDatacatalogV1beta1SystemTimestamps::class;
  protected $dataCatalogTimestampsDataType = '';
  public $description;
  public $displayName;
  public $name;

  
  public function setDataCatalogTimestamps(GoogleCloudDatacatalogV1beta1SystemTimestamps $dataCatalogTimestamps)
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
}


class_alias(GoogleCloudDatacatalogV1beta1EntryGroup::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1EntryGroup');
