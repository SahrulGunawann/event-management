<?php


namespace Google\Service\Gmail;

class ClassificationLabelValue extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = ClassificationLabelFieldValue::class;
  protected $fieldsDataType = 'array';
  
  public $labelId;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setLabelId($labelId)
  {
    $this->labelId = $labelId;
  }
  
  public function getLabelId()
  {
    return $this->labelId;
  }
}


class_alias(ClassificationLabelValue::class, 'Google_Service_Gmail_ClassificationLabelValue');
