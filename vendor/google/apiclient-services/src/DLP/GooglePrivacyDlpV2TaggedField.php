<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TaggedField extends \Google\Model
{
  
  public $customTag;
  protected $fieldType = GooglePrivacyDlpV2FieldId::class;
  protected $fieldDataType = '';
  protected $inferredType = GoogleProtobufEmpty::class;
  protected $inferredDataType = '';
  protected $infoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypeDataType = '';

  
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
  
  public function setInferred(GoogleProtobufEmpty $inferred)
  {
    $this->inferred = $inferred;
  }
  
  public function getInferred()
  {
    return $this->inferred;
  }
  
  public function setInfoType(GooglePrivacyDlpV2InfoType $infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
}


class_alias(GooglePrivacyDlpV2TaggedField::class, 'Google_Service_DLP_GooglePrivacyDlpV2TaggedField');
