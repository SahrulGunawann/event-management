<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2BigQueryOptions extends \Google\Collection
{
  
  public const SAMPLE_METHOD_SAMPLE_METHOD_UNSPECIFIED = 'SAMPLE_METHOD_UNSPECIFIED';
  
  public const SAMPLE_METHOD_TOP = 'TOP';
  
  public const SAMPLE_METHOD_RANDOM_START = 'RANDOM_START';
  protected $collection_key = 'includedFields';
  protected $excludedFieldsType = GooglePrivacyDlpV2FieldId::class;
  protected $excludedFieldsDataType = 'array';
  protected $identifyingFieldsType = GooglePrivacyDlpV2FieldId::class;
  protected $identifyingFieldsDataType = 'array';
  protected $includedFieldsType = GooglePrivacyDlpV2FieldId::class;
  protected $includedFieldsDataType = 'array';
  
  public $rowsLimit;
  
  public $rowsLimitPercent;
  
  public $sampleMethod;
  protected $tableReferenceType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $tableReferenceDataType = '';

  
  public function setExcludedFields($excludedFields)
  {
    $this->excludedFields = $excludedFields;
  }
  
  public function getExcludedFields()
  {
    return $this->excludedFields;
  }
  
  public function setIdentifyingFields($identifyingFields)
  {
    $this->identifyingFields = $identifyingFields;
  }
  
  public function getIdentifyingFields()
  {
    return $this->identifyingFields;
  }
  
  public function setIncludedFields($includedFields)
  {
    $this->includedFields = $includedFields;
  }
  
  public function getIncludedFields()
  {
    return $this->includedFields;
  }
  
  public function setRowsLimit($rowsLimit)
  {
    $this->rowsLimit = $rowsLimit;
  }
  
  public function getRowsLimit()
  {
    return $this->rowsLimit;
  }
  
  public function setRowsLimitPercent($rowsLimitPercent)
  {
    $this->rowsLimitPercent = $rowsLimitPercent;
  }
  
  public function getRowsLimitPercent()
  {
    return $this->rowsLimitPercent;
  }
  
  public function setSampleMethod($sampleMethod)
  {
    $this->sampleMethod = $sampleMethod;
  }
  
  public function getSampleMethod()
  {
    return $this->sampleMethod;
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


class_alias(GooglePrivacyDlpV2BigQueryOptions::class, 'Google_Service_DLP_GooglePrivacyDlpV2BigQueryOptions');
