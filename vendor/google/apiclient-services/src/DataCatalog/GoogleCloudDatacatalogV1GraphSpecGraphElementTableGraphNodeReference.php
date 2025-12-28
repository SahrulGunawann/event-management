<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1GraphSpecGraphElementTableGraphNodeReference extends \Google\Collection
{
  protected $collection_key = 'nodeTableColumns';
  
  public $edgeTableColumns;
  
  public $nodeAlias;
  
  public $nodeTableColumns;

  
  public function setEdgeTableColumns($edgeTableColumns)
  {
    $this->edgeTableColumns = $edgeTableColumns;
  }
  
  public function getEdgeTableColumns()
  {
    return $this->edgeTableColumns;
  }
  
  public function setNodeAlias($nodeAlias)
  {
    $this->nodeAlias = $nodeAlias;
  }
  
  public function getNodeAlias()
  {
    return $this->nodeAlias;
  }
  
  public function setNodeTableColumns($nodeTableColumns)
  {
    $this->nodeTableColumns = $nodeTableColumns;
  }
  
  public function getNodeTableColumns()
  {
    return $this->nodeTableColumns;
  }
}


class_alias(GoogleCloudDatacatalogV1GraphSpecGraphElementTableGraphNodeReference::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1GraphSpecGraphElementTableGraphNodeReference');
