<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TransformationDetailsStorageConfig extends \Google\Model
{
  protected $tableType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $tableDataType = '';

  
  public function setTable(GooglePrivacyDlpV2BigQueryTable $table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(GooglePrivacyDlpV2TransformationDetailsStorageConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2TransformationDetailsStorageConfig');
