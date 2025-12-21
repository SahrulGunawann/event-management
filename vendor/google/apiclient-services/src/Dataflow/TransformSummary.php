<?php


namespace Google\Service\Dataflow;

class TransformSummary extends \Google\Collection
{
  
  public const KIND_UNKNOWN_KIND = 'UNKNOWN_KIND';
  
  public const KIND_PAR_DO_KIND = 'PAR_DO_KIND';
  
  public const KIND_GROUP_BY_KEY_KIND = 'GROUP_BY_KEY_KIND';
  
  public const KIND_FLATTEN_KIND = 'FLATTEN_KIND';
  
  public const KIND_READ_KIND = 'READ_KIND';
  
  public const KIND_WRITE_KIND = 'WRITE_KIND';
  
  public const KIND_CONSTANT_KIND = 'CONSTANT_KIND';
  
  public const KIND_SINGLETON_KIND = 'SINGLETON_KIND';
  
  public const KIND_SHUFFLE_KIND = 'SHUFFLE_KIND';
  protected $collection_key = 'outputCollectionName';
  protected $displayDataType = DisplayData::class;
  protected $displayDataDataType = 'array';
  
  public $id;
  
  public $inputCollectionName;
  
  public $kind;
  
  public $name;
  
  public $outputCollectionName;

  
  public function setDisplayData($displayData)
  {
    $this->displayData = $displayData;
  }
  
  public function getDisplayData()
  {
    return $this->displayData;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInputCollectionName($inputCollectionName)
  {
    $this->inputCollectionName = $inputCollectionName;
  }
  
  public function getInputCollectionName()
  {
    return $this->inputCollectionName;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputCollectionName($outputCollectionName)
  {
    $this->outputCollectionName = $outputCollectionName;
  }
  
  public function getOutputCollectionName()
  {
    return $this->outputCollectionName;
  }
}


class_alias(TransformSummary::class, 'Google_Service_Dataflow_TransformSummary');
