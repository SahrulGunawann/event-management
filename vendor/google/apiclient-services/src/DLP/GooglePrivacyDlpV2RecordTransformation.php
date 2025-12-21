<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RecordTransformation extends \Google\Model
{
  
  public $containerTimestamp;
  
  public $containerVersion;
  protected $fieldIdType = GooglePrivacyDlpV2FieldId::class;
  protected $fieldIdDataType = '';

  
  public function setContainerTimestamp($containerTimestamp)
  {
    $this->containerTimestamp = $containerTimestamp;
  }
  
  public function getContainerTimestamp()
  {
    return $this->containerTimestamp;
  }
  
  public function setContainerVersion($containerVersion)
  {
    $this->containerVersion = $containerVersion;
  }
  
  public function getContainerVersion()
  {
    return $this->containerVersion;
  }
  
  public function setFieldId(GooglePrivacyDlpV2FieldId $fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
}


class_alias(GooglePrivacyDlpV2RecordTransformation::class, 'Google_Service_DLP_GooglePrivacyDlpV2RecordTransformation');
