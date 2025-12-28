<?php


namespace Google\Service\Firestore;

class BatchWriteRequest extends \Google\Collection
{
  protected $collection_key = 'writes';
  
  public $labels;
  protected $writesType = Write::class;
  protected $writesDataType = 'array';

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setWrites($writes)
  {
    $this->writes = $writes;
  }
  
  public function getWrites()
  {
    return $this->writes;
  }
}


class_alias(BatchWriteRequest::class, 'Google_Service_Firestore_BatchWriteRequest');
