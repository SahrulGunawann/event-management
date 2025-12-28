<?php


namespace Google\Service\Dataform;

class FetchFileDiffResponse extends \Google\Model
{
  
  public $formattedDiff;

  
  public function setFormattedDiff($formattedDiff)
  {
    $this->formattedDiff = $formattedDiff;
  }
  
  public function getFormattedDiff()
  {
    return $this->formattedDiff;
  }
}


class_alias(FetchFileDiffResponse::class, 'Google_Service_Dataform_FetchFileDiffResponse');
