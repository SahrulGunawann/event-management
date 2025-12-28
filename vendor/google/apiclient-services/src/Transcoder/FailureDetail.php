<?php


namespace Google\Service\Transcoder;

class FailureDetail extends \Google\Model
{
  
  public $description;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(FailureDetail::class, 'Google_Service_Transcoder_FailureDetail');
