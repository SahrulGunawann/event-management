<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2StatisticalTable extends \Google\Collection
{
  protected $collection_key = 'quasiIds';
  protected $quasiIdsType = GooglePrivacyDlpV2QuasiIdentifierField::class;
  protected $quasiIdsDataType = 'array';
  protected $relativeFrequencyType = GooglePrivacyDlpV2FieldId::class;
  protected $relativeFrequencyDataType = '';
  protected $tableType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $tableDataType = '';

  
  public function setQuasiIds($quasiIds)
  {
    $this->quasiIds = $quasiIds;
  }
  
  public function getQuasiIds()
  {
    return $this->quasiIds;
  }
  
  public function setRelativeFrequency(GooglePrivacyDlpV2FieldId $relativeFrequency)
  {
    $this->relativeFrequency = $relativeFrequency;
  }
  
  public function getRelativeFrequency()
  {
    return $this->relativeFrequency;
  }
  
  public function setTable(GooglePrivacyDlpV2BigQueryTable $table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(GooglePrivacyDlpV2StatisticalTable::class, 'Google_Service_DLP_GooglePrivacyDlpV2StatisticalTable');
