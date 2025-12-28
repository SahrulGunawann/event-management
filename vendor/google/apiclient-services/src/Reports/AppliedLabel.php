<?php


namespace Google\Service\Reports;

class AppliedLabel extends \Google\Collection
{
  protected $collection_key = 'fieldValues';
  protected $fieldValuesType = FieldValue::class;
  protected $fieldValuesDataType = 'array';
  
  public $id;
  protected $reasonType = Reason::class;
  protected $reasonDataType = '';
  
  public $title;

  
  public function setFieldValues($fieldValues)
  {
    $this->fieldValues = $fieldValues;
  }
  
  public function getFieldValues()
  {
    return $this->fieldValues;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setReason(Reason $reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(AppliedLabel::class, 'Google_Service_Reports_AppliedLabel');
