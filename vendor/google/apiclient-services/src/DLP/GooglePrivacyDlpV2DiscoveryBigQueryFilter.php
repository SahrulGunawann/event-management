<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryBigQueryFilter extends \Google\Model
{
  protected $otherTablesType = GooglePrivacyDlpV2AllOtherBigQueryTables::class;
  protected $otherTablesDataType = '';
  protected $tableReferenceType = GooglePrivacyDlpV2TableReference::class;
  protected $tableReferenceDataType = '';
  protected $tablesType = GooglePrivacyDlpV2BigQueryTableCollection::class;
  protected $tablesDataType = '';

  
  public function setOtherTables(GooglePrivacyDlpV2AllOtherBigQueryTables $otherTables)
  {
    $this->otherTables = $otherTables;
  }
  
  public function getOtherTables()
  {
    return $this->otherTables;
  }
  
  public function setTableReference(GooglePrivacyDlpV2TableReference $tableReference)
  {
    $this->tableReference = $tableReference;
  }
  
  public function getTableReference()
  {
    return $this->tableReference;
  }
  
  public function setTables(GooglePrivacyDlpV2BigQueryTableCollection $tables)
  {
    $this->tables = $tables;
  }
  
  public function getTables()
  {
    return $this->tables;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryBigQueryFilter::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryBigQueryFilter');
