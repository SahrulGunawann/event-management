<?php


namespace Google\Service\Drive;

class ModifyLabelsRequest extends \Google\Collection
{
  protected $collection_key = 'labelModifications';
  
  public $kind;
  protected $labelModificationsType = LabelModification::class;
  protected $labelModificationsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelModifications($labelModifications)
  {
    $this->labelModifications = $labelModifications;
  }
  
  public function getLabelModifications()
  {
    return $this->labelModifications;
  }
}


class_alias(ModifyLabelsRequest::class, 'Google_Service_Drive_ModifyLabelsRequest');
