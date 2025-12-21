<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataProfileFindingRecordLocation extends \Google\Model
{
  protected $fieldType = GooglePrivacyDlpV2FieldId::class;
  protected $fieldDataType = '';

  
  public function setField(GooglePrivacyDlpV2FieldId $field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(GooglePrivacyDlpV2DataProfileFindingRecordLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataProfileFindingRecordLocation');
