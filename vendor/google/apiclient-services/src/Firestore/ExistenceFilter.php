<?php


namespace Google\Service\Firestore;

class ExistenceFilter extends \Google\Model
{
  
  public $count;
  
  public $targetId;
  protected $unchangedNamesType = BloomFilter::class;
  protected $unchangedNamesDataType = '';

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
  
  public function setUnchangedNames(BloomFilter $unchangedNames)
  {
    $this->unchangedNames = $unchangedNames;
  }
  
  public function getUnchangedNames()
  {
    return $this->unchangedNames;
  }
}


class_alias(ExistenceFilter::class, 'Google_Service_Firestore_ExistenceFilter');
