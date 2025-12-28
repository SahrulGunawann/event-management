<?php


namespace Google\Service\DisplayVideo;

class CreateAssetRequest extends \Google\Model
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


class_alias(CreateAssetRequest::class, 'Google_Service_DisplayVideo_CreateAssetRequest');
