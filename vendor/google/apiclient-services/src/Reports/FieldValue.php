<?php


namespace Google\Service\Reports;

class FieldValue extends \Google\Model
{
  protected $dateValueType = Date::class;
  protected $dateValueDataType = '';
  
  public $displayName;
  
  public $id;
  
  public $integerValue;
  
  public $longTextValue;
  protected $reasonType = Reason::class;
  protected $reasonDataType = '';
  protected $selectionListValueType = FieldValueSelectionListValue::class;
  protected $selectionListValueDataType = '';
  protected $selectionValueType = FieldValueSelectionValue::class;
  protected $selectionValueDataType = '';
  protected $textListValueType = FieldValueTextListValue::class;
  protected $textListValueDataType = '';
  
  public $textValue;
  
  public $type;
  
  public $unsetValue;
  protected $userListValueType = FieldValueUserListValue::class;
  protected $userListValueDataType = '';
  protected $userValueType = FieldValueUserValue::class;
  protected $userValueDataType = '';

  
  public function setDateValue(Date $dateValue)
  {
    $this->dateValue = $dateValue;
  }
  
  public function getDateValue()
  {
    return $this->dateValue;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIntegerValue($integerValue)
  {
    $this->integerValue = $integerValue;
  }
  
  public function getIntegerValue()
  {
    return $this->integerValue;
  }
  
  public function setLongTextValue($longTextValue)
  {
    $this->longTextValue = $longTextValue;
  }
  
  public function getLongTextValue()
  {
    return $this->longTextValue;
  }
  
  public function setReason(Reason $reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setSelectionListValue(FieldValueSelectionListValue $selectionListValue)
  {
    $this->selectionListValue = $selectionListValue;
  }
  
  public function getSelectionListValue()
  {
    return $this->selectionListValue;
  }
  
  public function setSelectionValue(FieldValueSelectionValue $selectionValue)
  {
    $this->selectionValue = $selectionValue;
  }
  
  public function getSelectionValue()
  {
    return $this->selectionValue;
  }
  
  public function setTextListValue(FieldValueTextListValue $textListValue)
  {
    $this->textListValue = $textListValue;
  }
  
  public function getTextListValue()
  {
    return $this->textListValue;
  }
  
  public function setTextValue($textValue)
  {
    $this->textValue = $textValue;
  }
  
  public function getTextValue()
  {
    return $this->textValue;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUnsetValue($unsetValue)
  {
    $this->unsetValue = $unsetValue;
  }
  
  public function getUnsetValue()
  {
    return $this->unsetValue;
  }
  
  public function setUserListValue(FieldValueUserListValue $userListValue)
  {
    $this->userListValue = $userListValue;
  }
  
  public function getUserListValue()
  {
    return $this->userListValue;
  }
  
  public function setUserValue(FieldValueUserValue $userValue)
  {
    $this->userValue = $userValue;
  }
  
  public function getUserValue()
  {
    return $this->userValue;
  }
}


class_alias(FieldValue::class, 'Google_Service_Reports_FieldValue');
