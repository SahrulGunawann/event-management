<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2BigQueryKey extends \Google\Model
{
  
  public $rowNumber;
  protected $tableReferenceType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $tableReferenceDataType = '';

  
  public function setRowNumber($rowNumber)
  {
    $this->rowNumber = $rowNumber;
  }
  
  public function getRowNumber()
  {
    return $this->rowNumber;
  }
  
  public function setTableReference(GooglePrivacyDlpV2BigQueryTable $tableReference)
  {
    $this->tableReference = $tableReference;
  }
  
  public function getTableReference()
  {
    return $this->tableReference;
  }
}


class_alias(GooglePrivacyDlpV2BigQueryKey::class, 'Google_Service_DLP_GooglePrivacyDlpV2BigQueryKey');
