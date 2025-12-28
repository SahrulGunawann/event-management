<?php


namespace Google\Service\Drive;

class LabelFieldModification extends \Google\Collection
{
  protected $collection_key = 'setUserValues';
  
  public $fieldId;
  
  public $kind;
  
  public $setDateValues;
  
  public $setIntegerValues;
  
  public $setSelectionValues;
  
  public $setTextValues;
  
  public $setUserValues;
  
  public $unsetValues;

  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSetDateValues($setDateValues)
  {
    $this->setDateValues = $setDateValues;
  }
  
  public function getSetDateValues()
  {
    return $this->setDateValues;
  }
  
  public function setSetIntegerValues($setIntegerValues)
  {
    $this->setIntegerValues = $setIntegerValues;
  }
  
  public function getSetIntegerValues()
  {
    return $this->setIntegerValues;
  }
  
  public function setSetSelectionValues($setSelectionValues)
  {
    $this->setSelectionValues = $setSelectionValues;
  }
  
  public function getSetSelectionValues()
  {
    return $this->setSelectionValues;
  }
  
  public function setSetTextValues($setTextValues)
  {
    $this->setTextValues = $setTextValues;
  }
  
  public function getSetTextValues()
  {
    return $this->setTextValues;
  }
  
  public function setSetUserValues($setUserValues)
  {
    $this->setUserValues = $setUserValues;
  }
  
  public function getSetUserValues()
  {
    return $this->setUserValues;
  }
  
  public function setUnsetValues($unsetValues)
  {
    $this->unsetValues = $unsetValues;
  }
  
  public function getUnsetValues()
  {
    return $this->unsetValues;
  }
}


class_alias(LabelFieldModification::class, 'Google_Service_Drive_LabelFieldModification');
