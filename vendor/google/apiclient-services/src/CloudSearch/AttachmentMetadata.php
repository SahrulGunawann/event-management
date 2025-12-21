<?php


namespace Google\Service\CloudSearch;

class AttachmentMetadata extends \Google\Model
{
  
  public $filename;

  
  public function setFilename($filename)
  {
    $this->filename = $filename;
  }
  
  public function getFilename()
  {
    return $this->filename;
  }
}


class_alias(AttachmentMetadata::class, 'Google_Service_CloudSearch_AttachmentMetadata');
