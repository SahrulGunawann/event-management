<?php


namespace Google\Service\Dfareporting;

class DependentFieldValue extends \Google\Model
{
  
  public $elementId;
  
  public $fieldId;

  
  public function setElementId($elementId)
  {
    $this->elementId = $elementId;
  }
  
  public function getElementId()
  {
    return $this->elementId;
  }
  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
}


class_alias(DependentFieldValue::class, 'Google_Service_Dfareporting_DependentFieldValue');
