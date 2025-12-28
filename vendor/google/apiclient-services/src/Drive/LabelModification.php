<?php


namespace Google\Service\Drive;

class LabelModification extends \Google\Collection
{
  protected $collection_key = 'fieldModifications';
  protected $fieldModificationsType = LabelFieldModification::class;
  protected $fieldModificationsDataType = 'array';
  
  public $kind;
  
  public $labelId;
  
  public $removeLabel;

  
  public function setFieldModifications($fieldModifications)
  {
    $this->fieldModifications = $fieldModifications;
  }
  
  public function getFieldModifications()
  {
    return $this->fieldModifications;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelId($labelId)
  {
    $this->labelId = $labelId;
  }
  
  public function getLabelId()
  {
    return $this->labelId;
  }
  
  public function setRemoveLabel($removeLabel)
  {
    $this->removeLabel = $removeLabel;
  }
  
  public function getRemoveLabel()
  {
    return $this->removeLabel;
  }
}


class_alias(LabelModification::class, 'Google_Service_Drive_LabelModification');
