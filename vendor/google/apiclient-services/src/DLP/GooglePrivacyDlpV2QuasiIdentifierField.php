<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2QuasiIdentifierField extends \Google\Model
{
  
  public $customTag;
  protected $fieldType = GooglePrivacyDlpV2FieldId::class;
  protected $fieldDataType = '';

  
  public function setCustomTag($customTag)
  {
    $this->customTag = $customTag;
  }
  
  public function getCustomTag()
  {
    return $this->customTag;
  }
  
  public function setField(GooglePrivacyDlpV2FieldId $field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(GooglePrivacyDlpV2QuasiIdentifierField::class, 'Google_Service_DLP_GooglePrivacyDlpV2QuasiIdentifierField');
