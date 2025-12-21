<?php


namespace Google\Service\DriveActivity;

class AppliedLabelChangeDetail extends \Google\Collection
{
  protected $collection_key = 'types';
  protected $fieldChangesType = FieldValueChange::class;
  protected $fieldChangesDataType = 'array';
  
  public $label;
  
  public $title;
  
  public $types;

  
  public function setFieldChanges($fieldChanges)
  {
    $this->fieldChanges = $fieldChanges;
  }
  
  public function getFieldChanges()
  {
    return $this->fieldChanges;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(AppliedLabelChangeDetail::class, 'Google_Service_DriveActivity_AppliedLabelChangeDetail');
