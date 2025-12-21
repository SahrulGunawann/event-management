<?php


namespace Google\Service\Datastore;

class DatastoreReadOnly extends \Google\Model
{
  
  public $readTime;

  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
}


class_alias(DatastoreReadOnly::class, 'Google_Service_Datastore_DatastoreReadOnly');
