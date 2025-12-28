<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RecordKey extends \Google\Collection
{
  protected $collection_key = 'idValues';
  protected $bigQueryKeyType = GooglePrivacyDlpV2BigQueryKey::class;
  protected $bigQueryKeyDataType = '';
  protected $datastoreKeyType = GooglePrivacyDlpV2DatastoreKey::class;
  protected $datastoreKeyDataType = '';
  
  public $idValues;

  
  public function setBigQueryKey(GooglePrivacyDlpV2BigQueryKey $bigQueryKey)
  {
    $this->bigQueryKey = $bigQueryKey;
  }
  
  public function getBigQueryKey()
  {
    return $this->bigQueryKey;
  }
  
  public function setDatastoreKey(GooglePrivacyDlpV2DatastoreKey $datastoreKey)
  {
    $this->datastoreKey = $datastoreKey;
  }
  
  public function getDatastoreKey()
  {
    return $this->datastoreKey;
  }
  
  public function setIdValues($idValues)
  {
    $this->idValues = $idValues;
  }
  
  public function getIdValues()
  {
    return $this->idValues;
  }
}


class_alias(GooglePrivacyDlpV2RecordKey::class, 'Google_Service_DLP_GooglePrivacyDlpV2RecordKey');
