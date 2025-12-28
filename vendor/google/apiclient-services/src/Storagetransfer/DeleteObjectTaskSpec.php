<?php


namespace Google\Service\Storagetransfer;

class DeleteObjectTaskSpec extends \Google\Model
{
  
  public $generation;
  
  public $hardDeleteVersionedObject;
  
  public $name;
  
  public $size;

  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setHardDeleteVersionedObject($hardDeleteVersionedObject)
  {
    $this->hardDeleteVersionedObject = $hardDeleteVersionedObject;
  }
  
  public function getHardDeleteVersionedObject()
  {
    return $this->hardDeleteVersionedObject;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
}


class_alias(DeleteObjectTaskSpec::class, 'Google_Service_Storagetransfer_DeleteObjectTaskSpec');
