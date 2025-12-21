<?php


namespace Google\Service\Pubsub;

class NoWrapper extends \Google\Model
{
  
  public $writeMetadata;

  
  public function setWriteMetadata($writeMetadata)
  {
    $this->writeMetadata = $writeMetadata;
  }
  
  public function getWriteMetadata()
  {
    return $this->writeMetadata;
  }
}


class_alias(NoWrapper::class, 'Google_Service_Pubsub_NoWrapper');
