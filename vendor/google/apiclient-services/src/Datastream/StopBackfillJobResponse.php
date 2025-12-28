<?php


namespace Google\Service\Datastream;

class StopBackfillJobResponse extends \Google\Model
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


class_alias(StopBackfillJobResponse::class, 'Google_Service_Datastream_StopBackfillJobResponse');
