<?php


namespace Google\Service\Bigquery;

class MetadataCacheStatistics extends \Google\Collection
{
  protected $collection_key = 'tableMetadataCacheUsage';
  protected $tableMetadataCacheUsageType = TableMetadataCacheUsage::class;
  protected $tableMetadataCacheUsageDataType = 'array';

  
  public function setTableMetadataCacheUsage($tableMetadataCacheUsage)
  {
    $this->tableMetadataCacheUsage = $tableMetadataCacheUsage;
  }
  
  public function getTableMetadataCacheUsage()
  {
    return $this->tableMetadataCacheUsage;
  }
}


class_alias(MetadataCacheStatistics::class, 'Google_Service_Bigquery_MetadataCacheStatistics');
