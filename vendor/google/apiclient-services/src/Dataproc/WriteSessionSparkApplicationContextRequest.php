<?php


namespace Google\Service\Dataproc;

class WriteSessionSparkApplicationContextRequest extends \Google\Collection
{
  protected $collection_key = 'sparkWrapperObjects';
  
  public $parent;
  protected $sparkWrapperObjectsType = SparkWrapperObject::class;
  protected $sparkWrapperObjectsDataType = 'array';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setSparkWrapperObjects($sparkWrapperObjects)
  {
    $this->sparkWrapperObjects = $sparkWrapperObjects;
  }
  
  public function getSparkWrapperObjects()
  {
    return $this->sparkWrapperObjects;
  }
}


class_alias(WriteSessionSparkApplicationContextRequest::class, 'Google_Service_Dataproc_WriteSessionSparkApplicationContextRequest');
