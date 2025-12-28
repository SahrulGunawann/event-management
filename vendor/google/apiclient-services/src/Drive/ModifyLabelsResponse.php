<?php


namespace Google\Service\Drive;

class ModifyLabelsResponse extends \Google\Collection
{
  protected $collection_key = 'modifiedLabels';
  
  public $kind;
  protected $modifiedLabelsType = Label::class;
  protected $modifiedLabelsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setModifiedLabels($modifiedLabels)
  {
    $this->modifiedLabels = $modifiedLabels;
  }
  
  public function getModifiedLabels()
  {
    return $this->modifiedLabels;
  }
}


class_alias(ModifyLabelsResponse::class, 'Google_Service_Drive_ModifyLabelsResponse');
