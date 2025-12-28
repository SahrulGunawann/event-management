<?php


namespace Google\Service\Firestore;

class WriteRequest extends \Google\Collection
{
  protected $collection_key = 'writes';
  
  public $labels;
  
  public $streamId;
  
  public $streamToken;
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
  
  public function setStreamId($streamId)
  {
    $this->streamId = $streamId;
  }
  
  public function getStreamId()
  {
    return $this->streamId;
  }
  
  public function setStreamToken($streamToken)
  {
    $this->streamToken = $streamToken;
  }
  
  public function getStreamToken()
  {
    return $this->streamToken;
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


class_alias(WriteRequest::class, 'Google_Service_Firestore_WriteRequest');
