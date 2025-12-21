<?php


namespace Google\Service\Firestore;

class FirestoreReadOnly extends \Google\Model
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


class_alias(FirestoreReadOnly::class, 'Google_Service_Firestore_FirestoreReadOnly');
