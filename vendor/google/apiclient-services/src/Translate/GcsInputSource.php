<?php


namespace Google\Service\Translate;

class GcsInputSource extends \Google\Model
{
  
  public $inputUri;

  
  public function setInputUri($inputUri)
  {
    $this->inputUri = $inputUri;
  }
  
  public function getInputUri()
  {
    return $this->inputUri;
  }
}


class_alias(GcsInputSource::class, 'Google_Service_Translate_GcsInputSource');
