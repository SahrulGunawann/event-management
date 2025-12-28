<?php


namespace Google\Service\Translate;

class GcsOutputDestination extends \Google\Model
{
  
  public $outputUriPrefix;

  
  public function setOutputUriPrefix($outputUriPrefix)
  {
    $this->outputUriPrefix = $outputUriPrefix;
  }
  
  public function getOutputUriPrefix()
  {
    return $this->outputUriPrefix;
  }
}


class_alias(GcsOutputDestination::class, 'Google_Service_Translate_GcsOutputDestination');
