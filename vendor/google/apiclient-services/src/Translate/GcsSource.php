<?php


namespace Google\Service\Translate;

class GcsSource extends \Google\Model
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


class_alias(GcsSource::class, 'Google_Service_Translate_GcsSource');
