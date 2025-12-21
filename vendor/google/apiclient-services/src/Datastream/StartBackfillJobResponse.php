<?php


namespace Google\Service\Datastream;

class StartBackfillJobResponse extends \Google\Model
{
  protected $objectType = StreamObject::class;
  protected $objectDataType = '';

  
  public function setObject(StreamObject $object)
  {
    $this->object = $object;
  }
  
  public function getObject()
  {
    return $this->object;
  }
}


class_alias(StartBackfillJobResponse::class, 'Google_Service_Datastream_StartBackfillJobResponse');
