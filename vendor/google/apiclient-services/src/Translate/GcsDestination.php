<?php


namespace Google\Service\Translate;

class GcsDestination extends \Google\Model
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


class_alias(GcsDestination::class, 'Google_Service_Translate_GcsDestination');
