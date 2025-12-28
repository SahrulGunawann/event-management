<?php


namespace Google\Service\Gmail;

class ClassificationLabelFieldValue extends \Google\Model
{
  
  public $fieldId;
  
  public $selection;

  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setSelection($selection)
  {
    $this->selection = $selection;
  }
  
  public function getSelection()
  {
    return $this->selection;
  }
}


class_alias(ClassificationLabelFieldValue::class, 'Google_Service_Gmail_ClassificationLabelFieldValue');
