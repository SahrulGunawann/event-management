<?php


namespace Google\Service\DriveActivity;

class FieldValueChange extends \Google\Model
{
  
  public $displayName;
  
  public $fieldId;
  protected $newValueType = FieldValue::class;
  protected $newValueDataType = '';
  protected $oldValueType = FieldValue::class;
  protected $oldValueDataType = '';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setNewValue(FieldValue $newValue)
  {
    $this->newValue = $newValue;
  }
  
  public function getNewValue()
  {
    return $this->newValue;
  }
  
  public function setOldValue(FieldValue $oldValue)
  {
    $this->oldValue = $oldValue;
  }
  
  public function getOldValue()
  {
    return $this->oldValue;
  }
}


class_alias(FieldValueChange::class, 'Google_Service_DriveActivity_FieldValueChange');
