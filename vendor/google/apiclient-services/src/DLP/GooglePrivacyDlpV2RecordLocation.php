<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RecordLocation extends \Google\Model
{
  protected $fieldIdType = GooglePrivacyDlpV2FieldId::class;
  protected $fieldIdDataType = '';
  protected $recordKeyType = GooglePrivacyDlpV2RecordKey::class;
  protected $recordKeyDataType = '';
  protected $tableLocationType = GooglePrivacyDlpV2TableLocation::class;
  protected $tableLocationDataType = '';

  
  public function setFieldId(GooglePrivacyDlpV2FieldId $fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setRecordKey(GooglePrivacyDlpV2RecordKey $recordKey)
  {
    $this->recordKey = $recordKey;
  }
  
  public function getRecordKey()
  {
    return $this->recordKey;
  }
  
  public function setTableLocation(GooglePrivacyDlpV2TableLocation $tableLocation)
  {
    $this->tableLocation = $tableLocation;
  }
  
  public function getTableLocation()
  {
    return $this->tableLocation;
  }
}


class_alias(GooglePrivacyDlpV2RecordLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2RecordLocation');
