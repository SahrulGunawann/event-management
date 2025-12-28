<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1GraphSpec extends \Google\Collection
{
  protected $collection_key = 'nodeTables';
  protected $edgeTablesType = GoogleCloudDatacatalogV1GraphSpecGraphElementTable::class;
  protected $edgeTablesDataType = 'array';
  
  public $name;
  protected $nodeTablesType = GoogleCloudDatacatalogV1GraphSpecGraphElementTable::class;
  protected $nodeTablesDataType = 'array';

  
  public function setEdgeTables($edgeTables)
  {
    $this->edgeTables = $edgeTables;
  }
  
  public function getEdgeTables()
  {
    return $this->edgeTables;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeTables($nodeTables)
  {
    $this->nodeTables = $nodeTables;
  }
  
  public function getNodeTables()
  {
    return $this->nodeTables;
  }
}


class_alias(GoogleCloudDatacatalogV1GraphSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1GraphSpec');
